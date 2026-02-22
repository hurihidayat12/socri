<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VirusTotalService
{
    protected $apiKey;
    protected $baseUrl = 'https://www.virustotal.com/api/v3/';

    public function __construct()
    {
        $this->apiKey = config('services.virustotal.key');
    }

    protected function request($endpoint)
    {
        return Http::withHeaders([
            'x-apikey' => $this->apiKey
        ])->get($this->baseUrl . $endpoint)->json();
    }

    public function getIp($ip)
    {
        return $this->request("ip_addresses/{$ip}");
    }

    public function getDomain($domain)
    {
        return $this->request("domains/{$domain}");
    }

    public function getUrl($urlId)
    {
        return $this->request("urls/{$urlId}");
    }

    public function getFile($hash)
    {
        return $this->request("files/{$hash}");
    }
}