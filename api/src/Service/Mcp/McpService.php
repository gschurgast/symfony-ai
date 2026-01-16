<?php

declare(strict_types=1);

namespace App\Service\Mcp;

use App\Service\Mcp\Client\McpServerRegistry;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Service that manages MCP server registry and configuration
 */
class McpService
{
    private McpServerRegistry $registry;

    public function __construct(
        HttpClientInterface $httpClient,
    ) {
        $this->registry = new McpServerRegistry($httpClient);
    }

    /**
     * Add an MCP server to the registry using an endpoint configuration
     */
    public function addServer(McpEndpointInterface $endpoint): self
    {
        $this->registry->addServer(
            $endpoint->getName(),
            $endpoint->getEndpoint(),
            $endpoint->getApiKey()
        );
        return $this;
    }

    /**
     * Get the MCP server registry
     */
    public function getRegistry(): McpServerRegistry
    {
        return $this->registry;
    }

    /**
     * Get all tools from all servers in OpenAI format
     */
    public function getAllTools(): array
    {
        return $this->registry->getAllToolsForOpenAI();
    }

    /**
     * Call a tool - automatically routes to the correct server
     */
    public function callTool(string $toolName, array $arguments = []): array
    {
        return $this->registry->callTool($toolName, $arguments);
    }

    /**
     * Get list of all server names
     */
    public function getServerNames(): array
    {
        return $this->registry->getServerNames();
    }

    /**
     * Get tool count per server
     */
    public function getToolCounts(): array
    {
        return $this->registry->getToolCounts();
    }
}
