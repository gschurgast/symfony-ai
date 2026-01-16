<?php

declare(strict_types=1);

namespace App\Service\Mcp\Endpoint;

use App\Service\Mcp\McpEndpointInterface;

/**
 * Inventory MCP endpoint configuration
 */
class InventoryEndpoint implements McpEndpointInterface
{
    public function getEndpoint(): string
    {
        return 'http://inventory-service/_mcp';
    }

    public function getName(): string
    {
        return 'inventory';
    }

    public function getApiKey(): ?string
    {
        return null;
    }
}
