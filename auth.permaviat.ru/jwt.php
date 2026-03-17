<?php

require_once __DIR__ . '/config.php';

function base64url_encode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data)
{
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'));
}

function jwt_encode($payload, $secret = JWT_SECRET)
{
    $header = array('alg' => 'HS256', 'typ' => 'JWT');
    $headerEncoded  = base64url_encode(json_encode($header, JSON_UNESCAPED_UNICODE));
    $payloadEncoded = base64url_encode(json_encode($payload, JSON_UNESCAPED_UNICODE));
    $unsignedToken = $headerEncoded . '.' . $payloadEncoded;
    $signature     = hash_hmac('sha256', $unsignedToken, $secret, true);
    $signatureEncoded = base64url_encode($signature);
    return $unsignedToken . '.' . $signatureEncoded;
}

function jwt_decode($token, $secret = JWT_SECRET)
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;
    $unsignedToken = $headerEncoded . '.' . $payloadEncoded;
    $expectedSignature = base64url_encode(hash_hmac('sha256', $unsignedToken, $secret, true));
    if (!hash_equals($expectedSignature, $signatureEncoded)) {
        return null;
    }
    $payloadJson = base64url_decode($payloadEncoded);
    $payload = json_decode($payloadJson, true);
    if (!is_array($payload)) {
        return null;
    }
    if (isset($payload['exp']) && time() >= (int)$payload['exp']) {
        return null;
    }
    return $payload;
}