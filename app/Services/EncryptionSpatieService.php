<?php

namespace App\Services;

class EncryptionSpatieService
{
    private string $secretKey;
    private string $cipher = 'AES-256-CBC';
    private int $ivLength;

    public function __construct()
    {
        // Use your application key as the basis for the secret key.
        $this->secretKey = hash('sha256', config('app.key'));
        $this->ivLength  = openssl_cipher_iv_length($this->cipher);
    }

    public function encrypt(string $data): string
    {
        $iv        = random_bytes($this->ivLength);
        $encrypted = openssl_encrypt($data, $this->cipher, $this->secretKey, 0, $iv);

        return base64_encode($iv . $encrypted);
    }

    public function decrypt(string $encryptedData): ?string
    {
        $decoded       = base64_decode($encryptedData);
        $iv            = substr($decoded, 0, $this->ivLength);
        $encryptedText = substr($decoded, $this->ivLength);

        return openssl_decrypt($encryptedText, $this->cipher, $this->secretKey, 0, $iv) ?: null;
    }
}
