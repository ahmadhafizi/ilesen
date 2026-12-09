<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Requestor;
use App\Models\StoreSign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Twilio\Rest\Client as Twilio;

class Hafizi3Controller extends Controller
{
    public function promoteRenew()
    {
        $requestors = Requestor::leftJoin('applications', 'applications.id', '=', 'requestors.application_id')
            ->where('applications.status', 'migrated')
            ->where('applications.is_migrated', 1)
            ->whereNull('applications.notification1')
            ->WhereNotNull('requestors.phone')
            ->select('requestors.*', 'applications.account_no', 'applications.series_no', 'applications.ref_no')
            ->limit(30)
            ->get();

        $sid    = config('app.twilio_sid');
        $token  = config('app.twilio_token');
        $twilio = new Twilio($sid, $token);

        foreach ($requestors as $requestor) {
            $link_renew = url('/') . '/pembaharuan/application/detail' . '/' . $requestor->ref_no . '/edit';
            if (!empty($requestor->phone)) {
                $message = $twilio->messages
                    ->create("whatsapp:" . $requestor->phone, // to
                        array(
                            "from"             => "whatsapp:+60393880470", // from
                            "contentSid"       => "HXc95c9f6103fd647b3475637cd12cae63",
                            "contentVariables" => '{
                            "1":"' . $requestor->name . '",
                            "2":"' . $link_renew . '"
                        }',
                            "body"             => "Your Message",
                        )
                    );
            }
            $application                = Application::where('ref_no', $requestor->ref_no)->first();
            $application->notification1 = 1;
            $application->save();
        }
    }
}
