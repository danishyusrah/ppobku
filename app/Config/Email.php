<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = '';
    public string $fromName   = '';
    public string $recipients = '';
    public string $userAgent = 'CodeIgniter';
    public string $protocol = 'mail';
    public string $mailPath = '/usr/sbin/sendmail';
    public string $SMTPHost = '';
    public string $SMTPUser = '';
    public string $SMTPPass = '';
    public int $SMTPPort = 25;
    public int $SMTPTimeout = 5;
    public bool $SMTPKeepAlive = false;
    public string $SMTPCrypto = 'tls';
    public bool $wordWrap = true;
    public int $wrapChars = 76;
    public string $mailType = 'text';
    public string $charset = 'UTF-8';
    public bool $validate = false;
    public int $priority = 3;
    public string $CRLF = "\r\n";
    public string $newline = "\r\n";
    public bool $BCCBatchMode = false;
    public int $BCCBatchSize = 200;
    public bool $DSN = false;

    public function __construct()
    {
        parent::__construct();

        // Mengambil konfigurasi dari file .env
        $this->fromEmail     = env('email.fromEmail', 'no-reply@example.com');
        $this->fromName      = env('email.fromName', 'Pulsanya Bang');
        $this->SMTPHost      = env('email.SMTPHost');
        $this->SMTPUser      = env('email.SMTPUser');
        $this->SMTPPass      = env('email.SMTPPass');
        $this->SMTPPort      = (int)env('email.SMTPPort', 587);
        $this->SMTPCrypto    = env('email.SMTPCrypto', 'tls');
        $this->protocol      = env('email.protocol', 'smtp');
        
        // Selalu gunakan HTML untuk email notifikasi
        $this->mailType = 'html';
    }
}
