<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost:8080/';

    public array $allowedHostnames = [];

    public string $indexPage = '';

    public string $uriProtocol = 'REQUEST_URI';

    public string $defaultLocale = 'en';

    public bool $negotiateLocale = false;

    public array $supportedLocales = ['en'];

    public string $appTimezone = 'UTC';

    public string $charset = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    public array $proxyIPs = [];
    
    // PERBAIKAN FINAL: Memastikan spasi, '&', dan huruf besar/kecil diizinkan.
    public string $permittedURIChars = 'a-zA-Z 0-9~%.:_\-&';

    public bool $CSPEnabled = false;
}

