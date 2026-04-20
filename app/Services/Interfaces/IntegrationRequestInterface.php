<?php

namespace App\Services\Interfaces;

interface IntegrationRequestInterface
{

    public function setHeaders(array $headers): self;

    public function setUrl(string $url): self;

    public function setParams(array $params): self;

    public function setData(array $data): self;

    public function doGet(): array;

    public function doPost(): array;
}
