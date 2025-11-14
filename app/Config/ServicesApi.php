<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ServicesApi extends BaseConfig
{
    // Digiflazz
    public string $digiflazz_username = '';
    public string $digiflazz_apiKey = '';
    public string $digiflazz_apiUrl = '';
    public bool $digiflazz_testing = true;

    // Midtrans
    public string $midtrans_serverKey = '';
    public string $midtrans_clientKey = '';
    public bool $midtrans_isProduction = false;

    public function __construct()
    {
        parent::__construct();

        // Memuat nilai dari file .env.
        // Ini adalah cara yang lebih andal daripada getenv() langsung.
        $this->digiflazz_username   = env('digiflazz.username');
        $this->digiflazz_apiKey     = env('digiflazz.apiKey');
        $this->digiflazz_apiUrl     = env('digiflazz.apiUrl');
        $this->digiflazz_testing    = (bool) env('digiflazz.testing');

        $this->midtrans_serverKey   = env('midtrans.serverKey');
        $this->midtrans_clientKey   = env('midtrans.clientKey');
        $this->midtrans_isProduction = (bool) env('midtrans.isProduction');
    }
}
