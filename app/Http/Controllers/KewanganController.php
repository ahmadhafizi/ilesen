<?php

namespace App\Http\Controllers;

use App\Models\Amendment;
use App\Models\Application;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Models\Requestor;
use App\Services\MpsPaymentSender;
use DataTables;
use Illuminate\Http\Request;

class KewanganController extends Controller
{
    private const TYPES = [
        'lesen baharu perniagaan'       => 'Lesen Baharu Perniagaan',
        'pembaharuan lesen perniagaan'  => 'Pembaharuan Lesen Perniagaan',
        'lanjut tempoh lesen sementara' => 'Lanjut Tempoh Lesen Sementara',
        'pindaan lesen perniagaan'      => 'Pindaan Lesen Perniagaan',
        'permit penjaja processing'     => 'Permit Penjaja (Yuran Proses)',
        'permit penjaja complete'       => 'Permit Penjaja (Bayaran Permit)',
        'pembaharuan permit penjaja'    => 'Pembaharuan Permit Penjaja',
    ];

    private const APPLICATION_TYPES   = ['lesen baharu perniagaan', 'pindaan lesen perniagaan'];
    private const PERMIT_TYPES        = ['permit penjaja processing', 'permit penjaja complete'];
    private const RENEW_LICENSE_TYPES = ['pembaharuan lesen perniagaan', 'lanjut tempoh lesen sementara'];
    private const RENEW_PERMIT_TYPES  = ['pembaharuan permit penjaja'];

    public function index(Request $request)
    {
        $types  = $this->paid()->distinct()->orderBy('type')->pluck('type');
        $jenis  = $types->contains($request->jenis) ? $request->jenis : null;
        $status = in_array($request->status, ['dihantar', 'belum']) ? $request->status : null;

        $totals = [];
        foreach (['semua' => null, 'dihantar' => 'dihantar', 'belum' => 'belum'] as $key => $value) {
            $query        = $this->filtered($jenis, $value);
            $totals[$key] = ['count' => (clone $query)->count(), 'amount' => $query->sum('amount')];
        }

        return view('kewangan.index')->with([
            'types'  => $types->mapWithKeys(function ($type) {
                return [$type => $this->typeName($type)];
            }),
            'jenis'  => $jenis,
            'status' => $status,
            'totals' => $totals,
        ]);
    }

    public function getData(Request $request)
    {
        $query = $this->filtered($request->jenis, $request->status)->orderBy('transaction_time', 'desc')->orderBy('id', 'desc');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filter(function ($query) use ($request) {
                $keyword = trim((string) $request->input('search.value'));
                if ($keyword !== '') {
                    $this->search($query, $keyword);
                }
            })
            ->addColumn('date', function ($payment) {
                return $this->paidAt($payment);
            })
            ->addColumn('payer', function ($payment) {
                $payer = $this->payer($payment);
                return '<b>' . e($payer['company'] ?: '-') . '</b><br>' . e($payer['name']);
            })
            ->addColumn('jenis', function ($payment) {
                return $this->typeName($payment->type);
            })
            ->addColumn('receipt', function ($payment) {
                return $payment->mps_noresit ?: '-';
            })
            ->addColumn('total', function ($payment) {
                return number_format($payment->amount, 2);
            })
            ->addColumn('mps', function ($payment) {
                $html = $payment->mps_status == 'success'
                    ? '<span class="badge bg-success text-white">Sudah Dihantar</span>'
                    : '<span class="badge bg-warning text-dark">Belum Dihantar</span>';
                if ($payment->mps_status == 'success' && $payment->type == 'permit penjaja complete') {
                    $permit = Permit::find($payment->model_id);
                    if ($permit && $permit->charge_cagaran > 0 && $permit->cagaran_mps_status != 'success') {
                        $html .= '<br><span class="badge bg-warning text-dark mt-1">Cagaran Belum Dihantar</span>';
                    }
                }
                return $html;
            })
            ->addColumn('detail', function ($payment) {
                $html = '<a class="btn btn-primary btn-sm text-white px-3" href="' . url('kewangan/bayaran/' . $payment->id) . '">Maklumat</a>';
                if ($payment->mps_status != 'success') {
                    $html .= '<button type="button" class="btn btn-success btn-sm text-white px-3 text-nowrap btn-send-mps" data-url="' . url('kewangan/bayaran/' . $payment->id . '/hantar') . '" data-ref="' . e($payment->ref_no) . '" data-amount="' . number_format($payment->amount, 2) . '">Hantar ke MPS</button>';
                }
                return '<div class="d-grid gap-2">' . $html . '</div>';
            })
            ->only(['DT_RowIndex', 'date', 'ref_no', 'payer', 'jenis', 'receipt', 'total', 'mps', 'detail'])
            ->rawColumns(['payer', 'mps', 'detail'])
            ->toJson();
    }

    public function detail(Request $request, $id)
    {
        $payment = $this->paid()->where('id', $id)->firstOrFail();
        $payer   = $this->payer($payment);
        $permit  = $payment->type == 'permit penjaja complete' ? $payer['record'] : null;

        return view('kewangan.detail')->with([
            'payment' => $payment,
            'payer'   => $payer,
            'type'    => $this->typeName($payment->type),
            'date'    => $this->paidAt($payment),
            'channel' => ['1' => 'FPX', '5' => 'Kad Kredit / Debit'][(int) $payment->channel] ?? $payment->channel,
            'cagaran' => $permit && $permit->charge_cagaran > 0 ? $permit : null,
        ]);
    }

    public function send(Request $request, MpsPaymentSender $sender, $id)
    {
        $payment = $this->paid()->where('id', $id)->firstOrFail();
        $problem = $sender->send($payment);

        return response()->json([
            'success' => $problem === null,
            'message' => $problem ?? 'Bayaran ' . $payment->ref_no . ' berjaya dihantar ke MPS. No resit: ' . $payment->mps_noresit,
            'mock'    => !app()->environment('production'),
        ]);
    }

    private function paid()
    {
        return Payment::where('status', 1);
    }

    private function filtered($jenis, $status)
    {
        return $this->paid()
            ->when($jenis, function ($query, $jenis) {
                $query->where('type', $jenis);
            })
            ->when($status == 'dihantar', function ($query) {
                $query->where('mps_status', 'success');
            })
            ->when($status == 'belum', function ($query) {
                $query->where(function ($query) {
                    $query->whereNull('mps_status')->orWhere('mps_status', '!=', 'success');
                });
            });
    }

    private function search($query, $keyword)
    {
        $like         = '%' . addcslashes($keyword, '\\%_') . '%';
        $applications = Application::select('id')->where(function ($query) use ($like) {
            $query->where('name', 'like', $like)->orWhere('ref_no', 'like', $like)->orWhere('account_no', 'like', $like)
                ->orWhereIn('id', Requestor::select('application_id')->whereNotNull('application_id')->where('name', 'like', $like));
        });
        $permits = Permit::select('id')->where(function ($query) use ($like) {
            $query->where('name', 'like', $like)->orWhere('ref_no', 'like', $like)->orWhere('account_no', 'like', $like)
                ->orWhereIn('id', Hawker::select('permit_id')->where('role', 'owner')->whereNotNull('permit_id')->where('name', 'like', $like));
        });

        $query->where(function ($query) use ($like, $applications, $permits) {
            $query->where('ref_no', 'like', $like)
                ->orWhere('mps_noresit', 'like', $like)
                ->orWhere('transaction_id', 'like', $like)
                ->orWhere(function ($query) use ($applications) {
                    $query->whereIn('type', self::APPLICATION_TYPES)->whereIn('application_id', $applications);
                })
                ->orWhere(function ($query) use ($permits) {
                    $query->whereIn('type', self::PERMIT_TYPES)->whereIn('model_id', $permits);
                })
                ->orWhere(function ($query) use ($applications) {
                    $query->whereIn('type', self::RENEW_LICENSE_TYPES)
                        ->whereIn('model_id', Renew::select('id')->where('model_type', 'application')->whereIn('model_id', $applications));
                })
                ->orWhere(function ($query) use ($permits) {
                    $query->whereIn('type', self::RENEW_PERMIT_TYPES)
                        ->whereIn('model_id', Renew::select('id')->where('model_type', 'permit')->whereIn('model_id', $permits));
                });
        });
    }

    private function payer(Payment $payment)
    {
        $extra = [];
        $id    = $payment->application_id;
        if (in_array($payment->type, array_merge(self::RENEW_LICENSE_TYPES, self::RENEW_PERMIT_TYPES))) {
            $renew = Renew::find($payment->model_id);
            $id    = $renew->model_id ?? null;
            if ($renew) {
                $extra['No Rujukan Pembaharuan'] = $renew->ref_no;
            }
        } elseif (in_array($payment->type, self::PERMIT_TYPES)) {
            $id = $payment->model_id;
        } elseif (!empty($payment->amendment_id)) {
            $extra['No Rujukan Pindaan'] = Amendment::where('id', $payment->amendment_id)->value('ref_no');
        }

        $is_permit = in_array($payment->type, array_merge(self::PERMIT_TYPES, self::RENEW_PERMIT_TYPES));
        if ($is_permit) {
            $record = Permit::find($id);
            $name   = Hawker::where('permit_id', $id)->where('role', 'owner')->value('name');
            if ($record) {
                $extra = ['Jenis Permit' => PermitType::where('id', $record->permit_type_id)->value('name')] + $extra;
            }
        } else {
            $record = Application::find($id);
            $name   = Requestor::where('application_id', $id)->value('name');
        }

        return [
            'record'     => $record,
            'label'      => $is_permit ? 'Permit' : 'Lesen',
            'company'    => strtoupper((string) ($record->name ?? '')),
            'name'       => strtoupper((string) $name),
            'ssm_no'     => $record->ssm_no ?? null,
            'ref_no'     => $record->ref_no ?? null,
            'account_no' => $record && $record->mps_status == 'success' ? $record->account_no : null,
            'extra'      => $extra,
        ];
    }

    private function typeName($type)
    {
        return self::TYPES[$type] ?? ucwords((string) $type);
    }

    private function paidAt(Payment $payment)
    {
        $time = strtotime((string) $payment->transaction_time) ?: strtotime((string) $payment->created_at);
        return date('d-m-Y H:i:s', $time);
    }
}
