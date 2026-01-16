<?php

declare(strict_types=1);

namespace App\Service\Mcp\Endpoint;

use App\Service\Mcp\McpEndpointInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * CRM MCP endpoint configuration
 */
class CrmEndpoint implements McpEndpointInterface
{
    public function __construct(
        #[Autowire('%env(MCP_API_KEY)%')]
        private readonly string $apiKey,
    ) {
    }

    public function getEndpoint(): string
    {
        return 'http://nginx/_mcp';
    }

    public function getName(): string
    {
        return 'crm';
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }
}
