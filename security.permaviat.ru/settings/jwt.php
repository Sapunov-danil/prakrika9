<?php

// Секрет тот же, что и на auth.permaviat.ru
define('JWT_SECRET', 'SecretKey123');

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

