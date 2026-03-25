<?php

$passphrase = "ce4bc54ca732a7b355869d11f11738669032234e319dab6c72e0041bc7d4ac6f";

$config = [
    "private_key_bits" => 4096,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
];

$res = openssl_pkey_new($config);

openssl_pkey_export($res, $privateKey, $passphrase);

$publicKey = openssl_pkey_get_details($res)['key'];

file_put_contents(__DIR__ . '/config/jwt/private.pem', $privateKey);
file_put_contents(__DIR__ . '/config/jwt/public.pem', $publicKey);

echo "OK";