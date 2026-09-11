<?php

class Crypto 
{
    private string $cipherAlgo = 'aes-256-gcm';
    private string $key;

    public function __construct() {
        $envKey = getenv('APP_ENCRYPTION_KEY');
        $this->key = $envKey !== false ? $envKey : 'TGwOqP4EfXD33wYjk08fTaAH2GixK3KQ';
    }

    public function encrypt(string $data) {
        $ivLength = openssl_cipher_iv_length($this->cipherAlgo);
        $iv = openssl_random_pseudo_bytes($ivLength);
        $tag = '';

        $encrypted = openssl_encrypt(
            $data,
            $this->cipherAlgo,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        return base64_encode($iv . $tag . $encrypted);
    }

    public function decrypt(string $payload){
        $decoded = base64_decode($payload, true);
        if ($decoded === false) {
            return false;
        }

        $ivLength = openssl_cipher_iv_length($this->cipherAlgo);
        $tagLength = 16;

        if (strlen($decoded) < ($ivLength + $tagLength)) {
            return false;
        }

        $iv = substr($decoded, 0, $ivLength);
        $tag = substr($decoded, $ivLength, $tagLength);
        $ciphertext = substr($decoded, $ivLength + $tagLength);

        return openssl_decrypt(
            $ciphertext,
            $this->cipherAlgo,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );
    }
}
