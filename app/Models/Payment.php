<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public static function receiptNo()
    {
        $prefix = 'MYL';
        $latest = \App\Models\Payment::where('mps_noresit', 'like', $prefix . '%')->orderBy('mps_noresit', 'desc')->value('mps_noresit');
        if (!$latest) {
            $number = 1;
        } else {
            $number = (int) substr($latest, strlen($prefix));
            $number++;
        }
        return $prefix . str_pad($number, 9, '0', STR_PAD_LEFT);
    }

    public function title()
    {
        $titles = [
            'lesen baharu perniagaan'       => 'Permohonan Lesen Baharu',
            'pindaan lesen perniagaan'      => 'Pindaan Lesen Perniagaan',
            'pembaharuan lesen perniagaan'  => 'Pembaharuan Lesen Perniagaan',
            'lanjut tempoh lesen sementara' => 'Lanjut Tempoh Lesen Sementara',
            'permit penjaja processing'     => 'Fi Pemprosesan Permohonan Permit',
            'permit penjaja complete'       => 'Bayaran Permit',
            'pembaharuan permit penjaja'    => 'Pembaharuan Permit',
        ];
        return $titles[$this->type] ?? ucwords((string) $this->type);
    }

    public function retryUrl()
    {
        switch ($this->type) {
            case 'lesen baharu perniagaan':
                $ref_no = Application::where('id', $this->application_id)->where('payment_status', 'pending')->value('ref_no');
                $path   = 'payment/checkout/';
                break;
            case 'pindaan lesen perniagaan':
                $ref_no = Amendment::where('id', $this->amendment_id)->where('payment_status', 'pending')->value('ref_no');
                $path   = 'pindaan/checkout/';
                break;
            case 'pembaharuan lesen perniagaan':
            case 'lanjut tempoh lesen sementara':
                $ref_no = Renew::where('id', $this->model_id)->where('payment_status', 'pending')->value('ref_no');
                $path   = 'pembaharuan/checkout/';
                break;
            case 'pembaharuan permit penjaja':
                $ref_no = Renew::where('id', $this->model_id)->where('payment_status', 'pending')->value('ref_no');
                $path   = 'permit/pembaharuan/checkout/';
                break;
            case 'permit penjaja processing':
                $ref_no = Permit::where('id', $this->model_id)->where('status', 'pending')->where('payment_status', 'pending')->value('ref_no');
                $path   = 'permit/permohonan/checkout/processing/';
                break;
            case 'permit penjaja complete':
                $ref_no = Permit::where('id', $this->model_id)->where('status', 'approved')->where('payment_status', 'pending')->value('ref_no');
                $path   = 'permit/permohonan/checkout/complete/';
                break;
            default:
                $ref_no = null;
        }
        return $ref_no ? url($path . $ref_no) : null;
    }
}
