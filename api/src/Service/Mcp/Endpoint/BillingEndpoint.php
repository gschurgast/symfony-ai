<?php

declare(strict_types=1);

namespace App\Service\Mcp\Endpoint;

use App\Service\Mcp\McpEndpointInterface;

/**
 * Billing MCP endpoint configuration
 */
class BillingEndpoint implements McpEndpointInterface
{
    public function getEndpoint(): string
    {
        return 'http://billing-service/_mcp';
    }

    public function getName(): string
    {
        return 'billing';
    }

    public function getApiKey(): ?string
    {
        return null;
    }
}
