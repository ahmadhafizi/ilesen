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
use App\Models\User;
use App\Services\MpsManualRecord;
use App\Services\MpsPaymentSender;
use App\Services\XlsxFile;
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
        $status = in_array($request->status, ['dihantar', 'belum', 'menunggu']) ? $request->status : null;
        $dates  = $this->dates($request);

        $totals = [];
        foreach (['semua' => null, 'dihantar' => 'dihantar', 'belum' => 'belum'] as $key => $value) {
            $query        = $this->filtered($jenis, $value, $dates);
            $totals[$key] = ['count' => (clone $query)->count(), 'amount' => $query->sum('amount')];
        }

        return view('kewangan.index')->with([
            'types'  => $types->mapWithKeys(function ($type) {
                return [$type => $this->typeName($type)];
            }),
            'jenis'  => $jenis,
            'status' => $status,
            'dari'   => $dates[0],
            'hingga' => $dates[1],
            'totals' => $totals,
        ]);
    }

    public function getData(Request $request, MpsPaymentSender $sender, MpsManualRecord $manual)
    {
        $query = $this->filtered($request->jenis, $request->status, $this->dates($request))->orderBy('transaction_time', 'desc')->orderBy('id', 'desc');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filter(function ($query) use ($request) {
                $this->search($query, $request->input('search.value'));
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
                $color = ['Belum Dihantar' => 'bg-warning text-dark', 'Menunggu MPS' => 'bg-info text-white'][$this->mpsStatus($payment)] ?? 'bg-success text-white';
                $html  = '<span class="badge ' . $color . '">' . $this->mpsStatus($payment) . '</span>';
                if ($this->cagaranUnsent($payment)) {
                    $html .= '<br><span class="badge bg-warning text-dark mt-1">Cagaran Belum Dihantar</span>';
                }
                return $html;
            })
            ->addColumn('reason', function ($payment) use ($sender) {
                return (string) $sender->reason($payment);
            })
            ->addColumn('data', function ($payment) use ($sender) {
                return view('kewangan.data', $sender->preview($payment))->render();
            })
            ->addColumn('detail', function ($payment) use ($manual) {
                return view('kewangan.buttons', ['payment' => $payment, 'manual' => $manual->problem($payment) === null, 'list' => true])->render();
            })
            ->only(['DT_RowIndex', 'date', 'ref_no', 'payer', 'jenis', 'receipt', 'total', 'mps', 'reason', 'data', 'detail'])
            ->rawColumns(['payer', 'mps', 'data', 'detail'])
            ->toJson();
    }

    public function export(Request $request, MpsPaymentSender $sender)
    {
        set_time_limit(300);
        $dates = $this->dates($request);
        $query = $this->filtered($request->jenis, $request->status, $dates);
        $this->search($query, $request->cari);

        $columns = [
            'No' => 6, 'Tarikh Bayaran' => 20, 'No Rujukan' => 24, 'Syarikat' => 40, 'Nama' => 36, 'Jenis Bayaran' => 32,
            'No Resit' => 16, 'Jumlah (RM)' => 14, 'Status MPS' => 24, 'Status Cagaran' => 18, 'Sebab Belum Dihantar' => 60,
        ];
        $rows   = [];
        $params = [];
        foreach ($query->orderBy('transaction_time', 'desc')->orderBy('id', 'desc')->get() as $payment) {
            $payer   = $this->payer($payment);
            $cagaran = $payment->type == 'permit penjaja complete' && $payer['record'] && $payer['record']->charge_cagaran > 0;
            $data    = $this->exportData($sender->preview($payment));
            $params += array_fill_keys(array_keys($data), 22);
            $rows[]  = [[
                count($rows) + 1,
                $this->paidAt($payment),
                $payment->ref_no,
                $payer['company'],
                $payer['name'],
                $this->typeName($payment->type),
                $payment->mps_noresit,
                (float) $payment->amount,
                $this->mpsStatus($payment),
                $cagaran ? ($payer['record']->cagaran_mps_status == 'success' ? 'Sudah Dihantar' : 'Belum Dihantar') : '',
                $sender->reason($payment),
            ], $data];
        }

        $params = $this->sortParams($params);
        $file   = new XlsxFile($columns + $params);
        foreach ($rows as [$values, $data]) {
            foreach ($params as $param => $width) {
                $values[] = isset($data[$param]) ? (string) $data[$param] : '';
            }
            $file->add($values);
        }

        return response()->download($file->save(), 'senarai-bayaran-' . $this->period($dates) . date('Y-m-d-His') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    public function detail(Request $request, MpsManualRecord $manual, $id)
    {
        $payment = $this->paid()->where('id', $id)->firstOrFail();
        $payer   = $this->payer($payment);
        $permit  = $payment->type == 'permit penjaja complete' ? $payer['record'] : null;

        return view('kewangan.detail')->with([
            'payment' => $payment,
            'payer'   => $payer,
            'status'  => $this->mpsStatus($payment),
            'manual'  => $manual->problem($payment) === null,
            'user'    => $payment->mps_manual_by ? User::where('id', $payment->mps_manual_by)->value('name') : null,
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

    public function manual(Request $request, MpsManualRecord $manual, $id, $step)
    {
        $payment = $this->paid()->where('id', $id)->firstOrFail();
        if ($step == 'jana') {
            $problem = $manual->generate($payment, $request->user()->id);
        } elseif ($step == 'sahkan') {
            $problem = $manual->confirm($payment, $request->user()->id);
        } else {
            $problem = $manual->cancel($payment);
        }

        return response()->json([
            'success' => $problem === null,
            'message' => $problem,
            'receipt' => $payment->mps_noresit,
        ]);
    }

    private function paid()
    {
        return Payment::where('status', 1);
    }

    private function dates(Request $request)
    {
        $dates = array_map(function ($value) {
            $date = is_string($value) ? \DateTime::createFromFormat('!Y-m-d', $value) : false;
            return $date && $date->format('Y-m-d') === $value ? $value : null;
        }, [$request->dari, $request->hingga]);

        return $dates[0] && $dates[1] && $dates[0] > $dates[1] ? array_reverse($dates) : $dates;
    }

    private function period(array $dates)
    {
        return ($dates[0] ? 'dari-' . $dates[0] . '-' : '') . ($dates[1] ? 'hingga-' . $dates[1] . '-' : '');
    }

    private function filtered($jenis, $status, array $dates)
    {
        return $this->paid()
            ->when($jenis, function ($query, $jenis) {
                $query->where('type', $jenis);
            })
            ->when($dates[0], function ($query, $date) {
                $query->whereRaw("LEFT(REPLACE(transaction_time, '-', ''), 8) >= ?", [str_replace('-', '', $date)]);
            })
            ->when($dates[1], function ($query, $date) {
                $query->whereRaw("LEFT(REPLACE(transaction_time, '-', ''), 8) <= ?", [str_replace('-', '', $date)]);
            })
            ->when($status == 'dihantar', function ($query) {
                $query->where('mps_status', 'success');
            })
            ->when($status == 'menunggu', function ($query) {
                $query->where('mps_manual_status', MpsManualRecord::PENDING);
            })
            ->when($status == 'belum', function ($query) {
                $query->where(function ($query) {
                    $query->whereNull('mps_status')->orWhere('mps_status', '!=', 'success');
                });
            });
    }

    private function mpsStatus(Payment $payment)
    {
        if ($payment->mps_status == 'success') {
            return $payment->mps_manual_status == MpsManualRecord::CONFIRMED ? 'Sudah Dihantar (Manual)' : 'Sudah Dihantar';
        }
        return $payment->mps_manual_status == MpsManualRecord::PENDING ? 'Menunggu MPS' : 'Belum Dihantar';
    }

    private function cagaranUnsent(Payment $payment)
    {
        if ($payment->mps_status != 'success' || $payment->type != 'permit penjaja complete') {
            return false;
        }
        $permit = Permit::find($payment->model_id);
        return $permit && $permit->charge_cagaran > 0 && $permit->cagaran_mps_status != 'success';
    }

    private function exportData(array $preview)
    {
        $values = $preview['error'] ? ['Ralat Data MPS' => $preview['error']] : [];
        foreach ($preview['requests'] as $api => $data) {
            foreach ($data as $param => $value) {
                $values[($api == 'savepinda' ? 'savepinda 1' : $api) . ': ' . $param] = $value;
            }
        }
        return $values;
    }

    private function sortParams(array $params)
    {
        $apis  = array_flip(['savelesen', 'savepinda', 'savebayar', 'savecagaran', 'saveresit']);
        $order = [];
        $first = [];
        foreach (array_keys($params) as $i => $param) {
            [$api, $name]  = array_pad(explode(': ', $param, 2), 2, '');
            $parts         = explode('.', $name);
            $group         = $api . ': ' . $parts[0];
            $first[$api]   = $first[$api] ?? $this->apiNumber($api, $i);
            $first[$group] = $first[$group] ?? $i;
            $order[$param] = [$apis[explode(' ', $api)[0]] ?? -1, $first[$api], $first[$group], (int) ($parts[1] ?? 0), $i];
        }
        uksort($params, function ($a, $b) use ($order) {
            return $order[$a] <=> $order[$b];
        });
        return $params;
    }

    private function apiNumber($api, $default)
    {
        return preg_match('/ (\d+)$/', $api, $match) ? (int) $match[1] : $default;
    }

    private function search($query, $keyword)
    {
        $keyword = trim((string) $keyword);
        if ($keyword === '') {
            return;
        }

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
