<?php

declare(strict_types=1);

namespace App\Service\Mcp;

/**
 * Interface for MCP endpoint configurations
 * Each endpoint implementation provides its own endpoint URL, name, and API key
 */
interface McpEndpointInterface
{
    /**
     * Get the endpoint URL for this MCP server
     */
    public function getEndpoint(): string;

    /**
     * Get the server name
     */
    public function getName(): string;

    /**
     * Get the API key for this endpoint (null if no authentication required)
     */
    public function getApiKey(): ?string;
}
