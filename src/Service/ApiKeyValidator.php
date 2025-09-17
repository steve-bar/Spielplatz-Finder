<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class ApiKeyValidator
{
    public function __construct(
        private readonly ParameterBagInterface $params
    ) {}

    public function validate(string $apiKey): void
    {
        $validApiKey = $this->params->get('app.api_key');
        
        if (!hash_equals($validApiKey, $apiKey)) {
            throw new UnauthorizedHttpException('Bearer', 'Invalid API key');
        }
    }
}
