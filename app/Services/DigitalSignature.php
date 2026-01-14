<?php

namespace App\Services;

use Exception;

class DigitalSignature
{
    public function getPrivateKey(string $keyPass, string $keyAlias, string $keyFilePath): string
    {
        $cert_store = @file_get_contents($keyFilePath);
        if ($cert_store === false) {
            throw new Exception("Unable to read cert file: " . $keyFilePath);
        }

        $cert_info = [];
        if (!openssl_pkcs12_read($cert_store, $cert_info, $keyPass)) {
            throw new Exception("Unable to read/parse PKCS12. Check password/file: " . openssl_error_string());
        }

        if (empty($cert_info['pkey'])) {
            throw new Exception("Private key not found in PKCS12.");
        }

        return $cert_info['pkey'];
    }

    public function CreateSignature(string $content, string $privateKeyFilePath, string $privateKeyPass, string $privateKeyAlias): string
    {
        if ($content === '' || $content === null) {
            throw new Exception("Content is empty; cannot sign.");
        }

        $privateKey = $this->getPrivateKey($privateKeyPass, $privateKeyAlias, $privateKeyFilePath);

        $rawSignature = '';
        $ok = openssl_sign($content, $rawSignature, $privateKey, OPENSSL_ALGO_SHA1);

        if (!$ok) {
            throw new Exception("Failed to sign content: " . openssl_error_string());
        }

        return base64_encode($rawSignature);
    }
}
