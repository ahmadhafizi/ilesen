<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\Cache;

class MpsCancellation extends MpsService
{
    private const CANCEL_KEY = 'B4T4LL3S3N2026';
    private const MAX_REASON = 80;
    private const DONE_CODES = ['ALREADY_CANCELLED', 'DUPLICATE'];

    public function send(Application $application)
    {
        if (!$this->enabled() || $application->status != 'terminated') {
            return false;
        }

        try {
            return Cache::lock(self::LOCK, self::LOCK_SECONDS)->block(15, function () use ($application) {
                Application::whereNull('mps_cancel_status')->exists();
                $application->refresh();
                if ($application->mps_cancel_status == 'success') {
                    return true;
                }

                $problem = $this->problem($application);
                if ($problem) {
                    \Log::warning('MPS API batal lesen tidak dihantar', ['application' => $application->ref_no, 'sebab' => $problem]);
                    return false;
                }

                $response = $this->post('permitlesen/batallesen', $this->data($application), $application->ref_no, true);
                $done     = ($response['status'] ?? null) == 'success' || in_array($response['kod'] ?? null, self::DONE_CODES);

                $application->mps_cancel_status = $done ? 'success' : 'failed';
                $application->save();
                return $done;
            });
        } catch (\Throwable $ex) {
            \Log::error('MPS API gagal', [
                'application' => $application->ref_no,
                'error'       => get_class($ex) . ': ' . $ex->getMessage(),
            ]);
            return false;
        }
    }

    public function problem(Application $application)
    {
        if ($application->status != 'terminated') {
            return 'Lesen belum dibatalkan dalam iLesen';
        }
        if ($application->mps_status != 'success') {
            return 'Lesen tidak pernah dihantar ke MPS';
        }
        if (!preg_match('/^[1-9]\d{0,11}$/', (string) $application->account_no)) {
            return 'No akaun lesen bukan dari MPS: ' . $application->account_no;
        }
        if ($this->reason($application) === '') {
            return 'Tiada alasan pembatalan';
        }
        if (empty($this->cancelledAt($application))) {
            return 'Tarikh pembatalan tidak diketahui';
        }
        return null;
    }

    public function data(Application $application)
    {
        $date = date('Y-m-d H:i:s', strtotime($this->cancelledAt($application)));
        return [
            'noakaunlesen'      => (string) $application->account_no,
            'tarikh'            => $date,
            'alasan_pembatalan' => $this->reason($application),
            'token'             => hash_hmac('sha256', $application->account_no . self::CANCEL_KEY . $date, self::CANCEL_KEY),
        ];
    }

    private function reason(Application $application)
    {
        $reason = trim(preg_replace('/\s+/u', ' ', (string) $application->remark));
        return trim(mb_strcut(mb_strtoupper($reason), 0, self::MAX_REASON, 'UTF-8'));
    }

    private function cancelledAt(Application $application)
    {
        if (!empty($application->terminated_at)) {
            return $application->terminated_at;
        }

        $audit = $application->audits()->orderByDesc('id')->get()->first(function ($audit) {
            return ($audit->new_values['status'] ?? null) == 'terminated';
        });
        return $audit ? (string) $audit->created_at : null;
    }
}
