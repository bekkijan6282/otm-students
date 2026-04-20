<?php

namespace App\Services;

use App\Services\Interfaces\IntegrationRequestInterface;
use App\Services\Interfaces\PassportAuthInterface;
use Illuminate\Support\Facades\Http;

class IntegrationRequestService implements IntegrationRequestInterface
{
    protected array $headers;
    protected string $url;
    protected array $params;
    protected array $data;
    private int $attempts = 0;

    public function __construct(private readonly PassportAuthInterface $authService) {}

    /**
     * @param array $headers
     * @return self
     */
    public function setHeaders(array $headers): self
    {
        $this->headers = $headers;
        $this->headers['Authorization'] = "Bearer ".$this->authService->getAccessToken();

        return $this;
    }

    /**
     * @param string $url
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @param array $params
     * @return self
     */
    public function setParams(array $params): self
    {
        $this->params = $params;

        return $this;
    }

    /**
     * @param string $method
     * @return self
     */
    public function setData(array $data): self
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @return array
     */
    public function doGet(): array
    {
        $response = Http::withHeaders($this->headers)->get($this->url, $this->params);

        if ($response->status() === 401) {
            $this->attempts += 1;
            $this->headers['Authorization'] = "Bearer ".$this->authService->getAccessToken();
            return $this->doGet();
        }

        $this->attempts = 0;

        return [$response->json(), $response->status()];
    }

    /**
     * @return array
     */
    public function doPost(): array
    {
        $response = Http::withHeaders($this->headers)->post($this->url, $this->data);

        if ($response->status() === 401 && $this->attempts <= 3) {
            $this->attempts += 1;
            $this->authService->askToken();
            $this->headers['Authorization'] = "Bearer ".$this->authService->getAccessToken();

            return $this->doPost();
        }

        $this->attempts = 0;

        return [$response->json(), $response->status()];
    }
}
