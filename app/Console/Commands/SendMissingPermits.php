<?php

namespace App\Console\Commands;

use App\Models\Permit;
use App\Services\MpsPermit;
use Illuminate\Console\Command;

class SendMissingPermits extends Command
{
    protected $signature = 'mps:send-missing-permits {--dry-run} {--limit=0} {--ref=}';

    protected $description = 'Send paid permits, receipts and cagaran that are not yet in MPS';

    public function handle(MpsPermit $mps)
    {
        $dry_run = $this->option('dry-run');
        $limit   = (int) $this->option('limit');
        $permits = collect();
        $held    = 0;

        $candidates = Permit::where('status', 'success')
            ->when($this->option('ref'), function ($query, $ref) {
                $query->where('ref_no', $ref);
            })
            ->orderBy('id')
            ->get();

        foreach ($candidates as $permit) {
            if ($mps->isDone($permit)) {
                continue;
            }

            $problem = $mps->problem($permit) ?? ($mps->needsCagaran($permit) ? $mps->cagaranProblem($permit) : null);
            if ($problem) {
                $held++;
                $this->warn($permit->ref_no . ' | ' . $problem);
            }
            if ($mps->canSend($permit)) {
                $permits->push($permit);
            }
            if ($limit && $permits->count() == $limit) {
                break;
            }
        }

        $this->info($permits->count() . ' permit(s) to send, ' . $held . ' with a problem');

        if ($dry_run) {
            foreach ($permits as $permit) {
                $codes  = $mps->codes($permit);
                $period = $mps->period($permit);
                $this->line($permit->ref_no . ' | ' . $codes[0] . ' ' . $codes[1] . ' | ' . $period['start']->format('d/m/Y') . ' - ' . $period['end']->format('d/m/Y') . ' = ' . $period['length'] . $period['unit'] . ' | cagaran ' . ($mps->needsCagaran($permit) ? $permit->charge_cagaran : '-'));
            }
            return 0;
        }

        if (!$mps->enabled()) {
            $this->error('Only runs when APP_ENV=production. Use --dry-run to preview.');
            return 1;
        }
        if ($permits->isEmpty() || !$this->confirm('Send them to MPS now?')) {
            return 0;
        }

        $sent     = 0;
        $failed   = 0;
        $in_a_row = 0;
        foreach ($permits as $permit) {
            if ($mps->send($permit)) {
                $sent++;
                $in_a_row = 0;
                $this->info($permit->ref_no . ' | sent' . ($mps->needsCagaran($permit) ? ', cagaran not sent' : ''));
                continue;
            }

            $failed++;
            $in_a_row++;
            $this->error($permit->ref_no . ' | failed, see laravel.log');
            if ($in_a_row == 3) {
                $this->error('Stopped after 3 failures in a row');
                break;
            }
        }

        $this->info('Sent ' . $sent . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }
}
