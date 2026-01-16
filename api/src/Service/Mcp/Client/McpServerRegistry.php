<?php

declare(strict_types=1);

namespace App\Service\Mcp\Client;

use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Registry for multiple MCP servers
 * Aggregates tools from all configured MCP servers
 */
class McpServerRegistry
{
    /** @var array<string, McpHttpClient> */
    private array $clients = [];

    /** @var array<string, string> Tool name => server name mapping */
    private array $toolServerMap = [];

    public function __construct(
        private readonly HttpClientInterface $httpClient,
    ) {
    }

    /**
     * Add an MCP server to the registry
     */
    public function addServer(string $name, string $endpoint, ?string $apiKey = null): self
    {
        $this->clients[$name] = new McpHttpClient($this->httpClient, $endpoint, $name, $apiKey);
        return $this;
    }

    /**
     * Get all registered servers
     * @return array<string, McpHttpClient>
     */
    public function getServers(): array
    {
        return $this->clients;
    }

    /**
     * Get a specific server by name
     */
    public function getServer(string $name): ?McpHttpClient
    {
        return $this->clients[$name] ?? null;
    }

    /**
     * Get all tools from all servers in OpenAI format
     */
    public function getAllToolsForOpenAI(): array
    {
        $allTools = [];
        $this->toolServerMap = [];

        foreach ($this->clients as $serverName => $client) {
            $tools = $client->getToolsForOpenAI();
            foreach ($tools as $tool) {
                $toolName = $tool['function']['name'];
                $this->toolServerMap[$toolName] = $serverName;
                $allTools[] = $tool;
            }
        }

        return $allTools;
    }

    /**
     * Call a tool - automatically routes to the correct server
     */
    public function callTool(string $toolName, array $arguments = []): array
    {
        // Build tool map if not done yet
        if (empty($this->toolServerMap)) {
            $this->getAllToolsForOpenAI();
        }

        $serverName = $this->toolServerMap[$toolName] ?? null;

        if ($serverName === null) {
            return ['error' => "Tool not found: {$toolName}"];
        }

        $client = $this->clients[$serverName];
        return $client->callTool($toolName, $arguments);
    }

    /**
     * Get list of all server names
     */
    public function getServerNames(): array
    {
        return array_keys($this->clients);
    }

    /**
     * Get tool count per server
     */
    public function getToolCounts(): array
    {
        $counts = [];
        foreach ($this->clients as $name => $client) {
            $counts[$name] = count($client->getTools());
        }
        return $counts;
    }
}
