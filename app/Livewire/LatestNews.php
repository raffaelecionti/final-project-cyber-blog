<?php

namespace App\Livewire;

use GuzzleHttp\Client;
use Livewire\Component;
use App\Services\HttpService;

class LatestNews extends Component
{
    public $selectedCountry;
    public $news;
    protected $httpService;

    protected $countryApis = [
        'it' => 'https://newsapi.org/v2/top-headlines?country=it&apiKey=5fbe92849d5648eabcbe072a1cf91473',
        'gb' => 'https://newsapi.org/v2/top-headlines?country=gb&apiKey=5fbe92849d5648eabcbe072a1cf91473',
        'us' => 'https://newsapi.org/v2/top-headlines?country=us&apiKey=5fbe92849d5648eabcbe072a1cf91473',
    ];

    public function __construct()
    {
        $this->httpService = app(HttpService::class);
    }

    public function fetchNews()
    {
        if (!array_key_exists($this->selectedCountry, $this->countryApis)) {
            $this->news = 'Invalid selection';
            return;
        }

        $url = $this->countryApis[$this->selectedCountry];

        $this->news = json_decode($this->httpService->getRequest($url), true);
    }

    public function render()
    {
        return view('livewire.latest-news');
    }
}