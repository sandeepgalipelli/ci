<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jwt_library
{
    protected $algo = 'HS256';
    protected $secret;
    protected $default_ttl = 3600; // seconds

    public function __construct()
    {
        $CI =& get_instance();
        $this->secret = $CI->config->item('encryption_key');

        if (empty($this->secret)) {
            log_message('error', 'JWT library requires a non-empty encryption_key in config.php');
        }
    }

    public function generate_token(array $payload, $ttl = null)
    {
        $header = array(
            'typ' => 'JWT',
            'alg' => $this->algo
        );

        $issued_at = time();
        $ttl = $ttl === null ? $this->default_ttl : (int) $ttl;

        $payload['iat'] = $issued_at;
        $payload['exp'] = $issued_at + $ttl;

        $segments = array(
            $this->base64url_encode(json_encode($header)),
            $this->base64url_encode(json_encode($payload))
        );

        $signing_input = implode('.', $segments);
        $signature = $this->sign($signing_input, $this->secret);
        $segments[] = $this->base64url_encode($signature);

        return implode('.', $segments);
    }

    /**
     * Validate and decode a JWT.
     *
     * @param string $token
     * @return array|false  Returns payload array on success, FALSE on failure.
     */
    public function validate_token($token)
    {
        if (!is_string($token) || $token === '') {
            return false;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        list($headb64, $payloadb64, $sigb64) = $parts;

        $header = json_decode($this->base64url_decode($headb64), true);
        $payload = json_decode($this->base64url_decode($payloadb64), true);
        $signature = $this->base64url_decode($sigb64);

        if (!is_array($header) || !is_array($payload) || !$signature) {
            return false;
        }

        if (!isset($header['alg']) || $header['alg'] !== $this->algo) {
            return false;
        }

        $signing_input = $headb64 . '.' . $payloadb64;
        $expected = $this->sign($signing_input, $this->secret);

        if (!$this->hash_equals_safe($expected, $signature)) {
            return false;
        }

        if (isset($payload['exp']) && time() >= (int) $payload['exp']) {
            return false;
        }

        return $payload;
    }

    protected function sign($input, $key)
    {
        return hash_hmac('sha256', $input, $key, true);
    }

    protected function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function base64url_decode($data)
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Timing-attack safe string comparison (for older PHP versions).
     */
    protected function hash_equals_safe($known, $user)
    {
        if (function_exists('hash_equals')) {
            return hash_equals($known, $user);
        }

        if (!is_string($known) || !is_string($user)) {
            return false;
        }

        $len1 = strlen($known);
        $len2 = strlen($user);
        if ($len1 !== $len2) {
            return false;
        }

        $status = 0;
        for ($i = 0; $i < $len1; $i++) {
            $status |= ord($known[$i]) ^ ord($user[$i]);
        }

        return $status === 0;
    }
}

