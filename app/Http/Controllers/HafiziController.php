<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\ApplicationDocument;
use App\Models\ComplianceRisk;
use App\Models\License;
use App\Models\User;
use App\Models\UserOfficer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Twilio\Rest\Client as Twilio;

class HafiziController extends Controller
{
    public function sendPaymentLink()
    {
        $sid     = config('app.twilio_sid');
        $token   = config('app.twilio_token');
        $twilio  = new Twilio($sid, $token);
        $message = $twilio->messages
            ->create("whatsapp:+60147526412", // to
                array(
                    "from"             => "whatsapp:+60393880470", // from
                    "contentSid"       => "HXe74f85fcddb0590f2d791c6363093aef",
                    "contentVariables" => '{
                        "1":"AZMI BIN DAMRI",
                        "2":"https://ilesen.mps.gov.my/permit/permohonan/checkout/processing/f3rZTC4dOINR"
                    }',
                    "body"             => "Your Message",
                )
            );
    }

    public function sendComplianceFeedback()
    {
        $sid     = config('app.twilio_sid');
        $token   = config('app.twilio_token');
        $twilio  = new Twilio($sid, $token);
        $message = $twilio->messages
            ->create("whatsapp:+60125159311", // to
                array(
                    "from"             => "whatsapp:+60393880470", // from
                    "contentSid"       => "HX7b53fc6401d604d6785b4eed3211e0cf",
                    "contentVariables" => '{
                        "1":"AUDREY LOH QIAO XIN",
                        "2":"-Tidak Berkenaan-",
                        "3":"https://ilesen.mps.gov.my/pematuhan/requestor/53/cnHKJ6acl3Ex/result"
                    }',
                    "body"             => "Your Message",
                )
            );
    }

    public function addZoneCode()
    {
        $suggested_zones = '[
            {
                "address_id": "273",
                "kod_zone": "2",
                "kod_jalan": "311"
            },
            {
                "address_id": "557",
                "kod_zone": "3",
                "kod_jalan": "310"
            },
            {
                "address_id": "1213",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "1488",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "2356",
                "kod_zone": "4",
                "kod_jalan": "450"
            },
            {
                "address_id": "3209",
                "kod_zone": "3",
                "kod_jalan": "4145"
            },
            {
                "address_id": "3269",
                "kod_zone": "3",
                "kod_jalan": "368"
            },
            {
                "address_id": "3319",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3356",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3359",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "3374",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3377",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3389",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3394",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "3406",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3410",
                "kod_zone": "4",
                "kod_jalan": "491"
            },
            {
                "address_id": "3412",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3417",
                "kod_zone": "1",
                "kod_jalan": "315"
            },
            {
                "address_id": "3421",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "3437",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "3440",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3446",
                "kod_zone": "2",
                "kod_jalan": "357"
            },
            {
                "address_id": "3447",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3462",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "3464",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3471",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3478",
                "kod_zone": "2",
                "kod_jalan": "344"
            },
            {
                "address_id": "3481",
                "kod_zone": "4",
                "kod_jalan": "432"
            },
            {
                "address_id": "3490",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "3507",
                "kod_zone": "4",
                "kod_jalan": "4155"
            },
            {
                "address_id": "3510",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3516",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "3520",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3527",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3531",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "3565",
                "kod_zone": "4",
                "kod_jalan": "4120"
            },
            {
                "address_id": "4749",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "5758",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "7758",
                "kod_zone": "1",
                "kod_jalan": "3104"
            },
            {
                "address_id": "8212",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "12567",
                "kod_zone": "3",
                "kod_jalan": "462"
            },
            {
                "address_id": "15113",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "15121",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "15126",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "15130",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "15132",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "15142",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "15725",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "16593",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17069",
                "kod_zone": "3",
                "kod_jalan": "368"
            },
            {
                "address_id": "17072",
                "kod_zone": "2",
                "kod_jalan": "307"
            },
            {
                "address_id": "17803",
                "kod_zone": "1",
                "kod_jalan": "355"
            },
            {
                "address_id": "17813",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17815",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17830",
                "kod_zone": "4",
                "kod_jalan": "4164"
            },
            {
                "address_id": "17831",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17847",
                "kod_zone": "4",
                "kod_jalan": "406"
            },
            {
                "address_id": "17850",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17855",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17857",
                "kod_zone": "4",
                "kod_jalan": "491"
            },
            {
                "address_id": "17867",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "17876",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "17880",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17890",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17902",
                "kod_zone": "4",
                "kod_jalan": "407"
            },
            {
                "address_id": "17942",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17954",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "17957",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17960",
                "kod_zone": "2",
                "kod_jalan": "343"
            },
            {
                "address_id": "17967",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17969",
                "kod_zone": "1",
                "kod_jalan": "3104"
            },
            {
                "address_id": "17971",
                "kod_zone": "3",
                "kod_jalan": "310"
            },
            {
                "address_id": "17974",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17979",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17980",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17985",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17989",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "17994",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18002",
                "kod_zone": "2",
                "kod_jalan": "308"
            },
            {
                "address_id": "18004",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18006",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18009",
                "kod_zone": "1",
                "kod_jalan": "218"
            },
            {
                "address_id": "18010",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18013",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18019",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18022",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18023",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18028",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18038",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18046",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "18071",
                "kod_zone": "1",
                "kod_jalan": "203"
            },
            {
                "address_id": "18079",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "18080",
                "kod_zone": "1",
                "kod_jalan": "354"
            },
            {
                "address_id": "18099",
                "kod_zone": "4",
                "kod_jalan": "4164"
            },
            {
                "address_id": "18101",
                "kod_zone": "4",
                "kod_jalan": "4136"
            },
            {
                "address_id": "18104",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18108",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18113",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18121",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18125",
                "kod_zone": "1",
                "kod_jalan": "3134"
            },
            {
                "address_id": "18132",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18138",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18140",
                "kod_zone": "3",
                "kod_jalan": "375"
            },
            {
                "address_id": "18147",
                "kod_zone": "3",
                "kod_jalan": "370"
            },
            {
                "address_id": "18167",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18170",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18173",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18176",
                "kod_zone": "2",
                "kod_jalan": "357"
            },
            {
                "address_id": "18191",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18193",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18210",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18223",
                "kod_zone": "1",
                "kod_jalan": "218"
            },
            {
                "address_id": "18237",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18250",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18255",
                "kod_zone": "3",
                "kod_jalan": "358"
            },
            {
                "address_id": "18285",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18294",
                "kod_zone": "3",
                "kod_jalan": "310"
            },
            {
                "address_id": "18296",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "18306",
                "kod_zone": "4",
                "kod_jalan": "448"
            },
            {
                "address_id": "18319",
                "kod_zone": "2",
                "kod_jalan": "304"
            },
            {
                "address_id": "18321",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "18327",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18328",
                "kod_zone": "1",
                "kod_jalan": "312"
            },
            {
                "address_id": "18377",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18380",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18388",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18404",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "18419",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18425",
                "kod_zone": "3",
                "kod_jalan": "436"
            },
            {
                "address_id": "18432",
                "kod_zone": "4",
                "kod_jalan": "4117"
            },
            {
                "address_id": "18435",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18444",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18447",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18453",
                "kod_zone": "4",
                "kod_jalan": "4167"
            },
            {
                "address_id": "18456",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18458",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18463",
                "kod_zone": "1",
                "kod_jalan": "354"
            },
            {
                "address_id": "18472",
                "kod_zone": "1",
                "kod_jalan": "354"
            },
            {
                "address_id": "18478",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18486",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18496",
                "kod_zone": "1",
                "kod_jalan": "3104"
            },
            {
                "address_id": "18505",
                "kod_zone": "3",
                "kod_jalan": "310"
            },
            {
                "address_id": "18510",
                "kod_zone": "4",
                "kod_jalan": "407"
            },
            {
                "address_id": "18512",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18514",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18518",
                "kod_zone": "4",
                "kod_jalan": "459"
            },
            {
                "address_id": "18522",
                "kod_zone": "1",
                "kod_jalan": "355"
            },
            {
                "address_id": "18525",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18532",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18534",
                "kod_zone": "2",
                "kod_jalan": "4132"
            },
            {
                "address_id": "18537",
                "kod_zone": "1",
                "kod_jalan": "355"
            },
            {
                "address_id": "18538",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18545",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18550",
                "kod_zone": "1",
                "kod_jalan": "3104"
            },
            {
                "address_id": "18556",
                "kod_zone": "2",
                "kod_jalan": "305"
            },
            {
                "address_id": "18565",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18583",
                "kod_zone": "2",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18586",
                "kod_zone": "3",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18617",
                "kod_zone": "4",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18629",
                "kod_zone": "1",
                "kod_jalan": "99999"
            },
            {
                "address_id": "18632",
                "kod_zone": "4",
                "kod_jalan": "448"
            },
            {
                "address_id": "18635",
                "kod_zone": "4",
                "kod_jalan": "448"
            },
            {
                "address_id": "18642",
                "kod_zone": "1",
                "kod_jalan": "223"
            },
            {
                "address_id": "18646",
                "kod_zone": "1",
                "kod_jalan": "312"
            }
        ]';

        $suggested_zones = json_decode($suggested_zones, true);

        foreach ($suggested_zones as $suggested_zone) {

            $address = Address::find($suggested_zone['address_id']);

            if (!$address) {
                continue;
            }

            $address->zone = $suggested_zone['kod_zone'];
            $address->code = $suggested_zone['kod_jalan'];
            $address->save();
        }
    }

    public function activateRestoren()
    {
        $licenses = License::whereIn('activity_code', ['26-006-01', '26-006-02', '26-006-03'])->get();
        foreach ($licenses as $license) {
            $license->is_active      = 1;
            $license->cagaran_amount = $license->amount;
            $license->save();

            $application_document                = new ApplicationDocument;
            $application_document->license_id    = $license->id;
            $application_document->document_code = 'FOSIM';
            $application_document->document_name = 'FOSIM';
            $application_document->document_desc = 'Food Safety Information System of Malaysia';
            $application_document->prompt_ai     = "You are an AI document verification system specializing in Malaysian FOSIM (Food Safety Information System of Malaysia) food premises registration certificates.
            Examine ALL pages and images of the uploaded PDF and determine whether it is a genuine-looking official Certificate of Registration for Food Premises issued by the Ministry of Health Malaysia (Kementerian Kesihatan Malaysia).

            ### 1. Document Verification

            Look for indicators such as:

            - Ministry of Health Malaysia / Kementerian Kesihatan Malaysia.
            - Food Safety and Quality Programme / Program Keselamatan dan Kualiti Makanan.
            - Certificate of Registration for Food Premises / Perakuan Pendaftaran Premis Makanan.
            - Food Act 1983 / Akta Makanan 1983.
            - Food Hygiene Regulations 2009 / Peraturan-Peraturan Kebersihan Makanan 2009.
            - Official Malaysian Coat of Arms.
            - FOSIM registration number.
            - Registration details, QR code, and official document formatting.

            IMPORTANT:
            - Accept both Bahasa Malaysia and English versions.
            - Do not require an exact document layout or specific logo placement.
            - A QR code is not mandatory.
            - Minor differences in formatting, document versions or wording should not cause rejection.
            - Examine the overall document appearance and contents rather than relying on a single indicator.
            - Do not reject a document simply because some text is unclear or missing.
            - Distinguish actual food premises registration certificates from unrelated Ministry of Health documents.

            ### 2. Verification Decision

            Determine whether the document is reasonably identifiable as an official Malaysian food premises registration certificate.

            - Return true if the document contains sufficient indicators to establish that it is a FOSIM food premises registration certificate.
            - Return false if it is unrelated, unrecognized, or lacks sufficient evidence to identify it as a FOSIM registration certificate.

            Do not extract any personal, business, address or registration information.

            ### 3. Required JSON Output

            Return ONLY valid JSON without explanations or Markdown.

            {
                'is_legit_document': true
            }

            If the document is not a valid FOSIM registration document, return:

            {
                'is_legit_document': false
            }";
            $application_document->is_required = 1;
            $application_document->is_active   = 1;
            $application_document->save();
        }
    }
}
