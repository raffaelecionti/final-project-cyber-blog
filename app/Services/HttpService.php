<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class HttpService
{
    protected $client;
    protected $allowedDomains = ['internal.finance','newsapi.org'];
    protected $allowedProtocols = ['http', 'https'];
    protected $refererHeader; // Intestazione Referer
    public function __construct()
    {
        $this->refererHeader = config('app.url');
        $this->client = new Client();
    }

  
    // ... proprietà e __construct sopra, invariati ...

    public function getRequest($url)
    {
        $parsedUrl = parse_url($url);

        if (!in_array($parsedUrl['scheme'], $this->allowedProtocols)) {
            return 'Protocol not allowed';
        }

        if (!isset($parsedUrl['host']) || !in_array($parsedUrl['host'], $this->allowedDomains)) {
            return 'Domain not allowed';
        }

        // Dominio sensibile: consentito solo agli amministratori
        if ($parsedUrl['host'] === 'internal.finance' && !auth()->user()?->is_admin) {
            return 'Access denied: insufficient privileges';
        }

        $options['headers'] = ['Referer' => $this->refererHeader];

        try {
            $response = $this->client->request('GET', $url, $options);
            return $response->getBody()->getContents();
        } catch (RequestException $e) {
            return 'Something went wrong: ' . $e->getMessage();
        }
    }
}
