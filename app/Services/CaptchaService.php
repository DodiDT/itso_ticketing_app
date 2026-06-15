<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CaptchaService
{
    /**
     * Characters allowed in captcha (alphanumeric, no ambiguous chars)
     */
    protected string $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    /**
     * Captcha length
     */
    protected int $length = 4;

    /**
     * Session key for storing captcha
     */
    protected string $sessionKey = 'captcha_code';

    /**
     * Generate a new captcha code
     */
    public function generate(): string
    {
        $code = '';
        $charLength = strlen($this->characters);

        for ($i = 0; $i < $this->length; $i++) {
            $code .= $this->characters[random_int(0, $charLength - 1)];
        }

        // Store in session (case-insensitive verification)
        Session::put($this->sessionKey, strtolower($code));
        Session::put($this->sessionKey . '_display', $code); // Store display version

        return $code;
    }

    /**
     * Verify captcha code
     */
    public function verify(string $code): bool
    {
        $storedCode = Session::get($this->sessionKey);

        if (!$storedCode) {
            return false;
        }

        // Case-insensitive comparison
        $isValid = strtolower($code) === $storedCode;

        // Clear captcha after verification (one-time use)
        Session::remove($this->sessionKey);

        return $isValid;
    }

    /**
     * Get captcha length
     */
    public function getLength(): int
    {
        return $this->length;
    }
}
