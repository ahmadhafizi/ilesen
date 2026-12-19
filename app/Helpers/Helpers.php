<?php

use Illuminate\Http\UploadedFile;

function random_str($length, $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ')
{
    $pieces = [];
    $max    = mb_strlen($keyspace, '8bit') - 1;
    for ($i = 0; $i < $length; ++$i) {
        $pieces[] = $keyspace[random_int(0, $max)];
    }
    return implode('', $pieces);
}

function total_step()
{
    return 8;
}

function base64ToFile($base64)
{
    if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
        throw new Exception('Invalid base64 string');
    }

    $extension = strtolower($matches[1]);
    if ($extension === 'jpeg') {
        $extension = 'jpg';
    }

    // Remove base64 header
    $base64 = substr($base64, strpos($base64, ',') + 1);
    $base64 = str_replace(' ', '+', $base64);

    $fileData = base64_decode($base64);

    if ($fileData === false) {
        throw new Exception('Base64 decode failed');
    }

    // Create temp file
    $tmpPath = storage_path('app/tmp');
    if (!file_exists($tmpPath)) {
        mkdir($tmpPath, 0777, true);
    }

    $fileName = uniqid() . '.' . $extension;
    $fullPath = $tmpPath . '/' . $fileName;

    file_put_contents($fullPath, $fileData);

    return new UploadedFile(
        $fullPath,
        $fileName,
        'image/' . $extension,
        null,
        true // IMPORTANT
    );
}

function payment_bypassed()
{
    return app()->environment('local');
}

function payment_bypass_redirect($result_url)
{
    return redirect(url(parse_url($result_url, PHP_URL_PATH)));
}

function payment_bypass_result($payment_ref_no)
{
    $payment = \App\Models\Payment::where('ref_no', $payment_ref_no)->first();
    $amount  = $payment->amount ?? 0;

    return json_encode([[[
        'PAYMENT_DESCRIPTION'  => 'LOCAL BYPASS ' . $payment_ref_no,
        'PAYMENT_AMOUNT'       => $amount,
        'CHANNEL'              => $payment->channel ?? '01',
        'TRANSACTION_ID'       => 'LOCAL' . strtotime('now'),
        'TRANSACTION_ORDER_NO' => $payment_ref_no,
        'TRANSACTION_TIME'     => date('Y-m-d H:i:s'),
        'TRANSACTION_AMOUNT'   => $amount,
        'STATUS'               => '1',
        'STATUS_DESCRIPTION'   => 'Successful (local bypass)',
        'BUYER_BANK_ID'        => 'LOCAL',
        'BUYER_BANK_NAME'      => 'Local bypass',
        'SKEY'                 => null,
    ]]]);
}

function send_whatsapp($phone, $content_sid, array $variables = [])
{
    if (empty($phone)) {
        return null;
    }

    $vars = [];
    foreach ($variables as $key => $value) {
        $value             = trim(preg_replace('/\s+/', ' ', (string) $value));
        $vars[(string) $key] = ($value === '') ? '-' : $value;
    }

    try {
        $twilio = new \Twilio\Rest\Client(config('app.twilio_sid'), config('app.twilio_token'));

        return $twilio->messages->create('whatsapp:' . $phone, [
            'from'             => 'whatsapp:+60393880470',
            'contentSid'       => $content_sid,
            'contentVariables' => json_encode($vars, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'body'             => 'Your Message',
        ]);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('WhatsApp send failed', [
            'contentSid' => $content_sid,
            'error'      => $e->getMessage(),
        ]);

        return null;
    }
}
