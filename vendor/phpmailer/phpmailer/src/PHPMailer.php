<?php
namespace PHPMailer\PHPMailer;

class PHPMailer
{
    // ... [Other properties like $Host, $Mailer, etc.] ...
    public $Mailer = 'mail';
    public $Host = 'localhost';

    /**
     * FIX FOR LINE 81: This is the method your register.php is calling.
     * It must be present inside the class.
     */
    public function isSMTP()
    {
        $this->Mailer = 'smtp';
    }

    /**
     * Modern PHP Compatibility Fix for isValidHost
     */
    public static function isValidHost($host)
    {
        if (empty($host) || !is_string($host) || strlen($host) > 256 || !preg_match('/^([a-zA-Z0-9.-]+)$/', $host)) {
            return false;
        }

        // FILTER_FLAG_HOST_REQUIRED is removed in PHP 8+, so we just use the default
        return (bool) filter_var($host, FILTER_VALIDATE_DOMAIN);
    }

    // ... [Ensure other methods like send(), postSend(), etc., are below this] ...
}