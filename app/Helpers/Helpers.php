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
