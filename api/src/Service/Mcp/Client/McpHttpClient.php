<?php

declare(strict_types=1);

namespace App\Service\Mcp\Client;

use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * MCP HTTP Client - Connects to MCP servers via HTTP/SSE protocol
 */
class McpHttpClient
{
    private ?string $sessionId = null;
    private ?array $cachedTools = null;

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $endpoint,
        private readonly string $name = 'default',
        private readonly ?string $apiKey = null,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEndpoint(): string
    {
        return $this->endpoint;
    }

    /**
     * Initialize MCP session
     */
    public function initialize(): array
    {
        $options = [
            'headers' => $this->getAuthHeaders(),
            'json' => [
                'jsonrpc' => '2.0',
                'id' => 1,
                'method' => 'initialize',
                'params' => [
                    'protocolVersion' => '2024-11-05',
                    'capabilities' => [],
                    'clientInfo' => ['name' => 'symfony-ai-agent', 'version' => '1.0'],
                ],
            ],
        ];

        $response = $this->httpClient->request('POST', $this->endpoint, $options);

        $headers = $response->getHeaders();
        $this->sessionId = $headers['mcp-session-id'][0] ?? null;

        return $response->toArray();
    }

    /**
     * Get list of available tools from MCP server
     */
    public function getTools(): array
    {
        if ($this->cachedTools !== null) {
            return $this->cachedTools;
        }

        $this->ensureInitialized();

        $response = $this->sendRequest('tools/list', []);
        $this->cachedTools = $response['result']['tools'] ?? [];

        return $this->cachedTools;
    }

    /**
     * Call a tool on the MCP server
     */
    public function callTool(string $name, array $arguments = []): array
    {
        $this->ensureInitialized();

        $response = $this->sendRequest('tools/call', [
            'name' => $name,
            'arguments' => $arguments,
        ]);

        if (isset($response['error'])) {
            return ['error' => $response['error']['message'] ?? 'Unknown error'];
        }

        $content = $response['result']['content'] ?? [];
        if (!empty($content) && isset($content[0]['text'])) {
            return json_decode($content[0]['text'], true) ?? ['raw' => $content[0]['text']];
        }

        return $response['result'] ?? [];
    }

    /**
     * Convert MCP tools to OpenAI function format
     */
    public function getToolsForOpenAI(): array
    {
        $mcpTools = $this->getTools();
        $openAiTools = [];

        foreach ($mcpTools as $tool) {
            $openAiTools[] = [
                'type' => 'function',
                'function' => [
                    'name' => $tool['name'],
                    'description' => $tool['description'] ?? '',
                    'parameters' => $tool['inputSchema'] ?? ['type' => 'object', 'properties' => []],
                ],
            ];
        }

        return $openAiTools;
    }

    /**
     * Check if a tool exists on this server
     */
    public function hasTool(string $name): bool
    {
        foreach ($this->getTools() as $tool) {
            if ($tool['name'] === $name) {
                return true;
            }
        }
        return false;
    }

    private function ensureInitialized(): void
    {
        if ($this->sessionId === null) {
            $this->initialize();
        }
    }

    private function sendRequest(string $method, array $params): array
    {
        $headers = $this->getAuthHeaders();
        $headers['Mcp-Session-Id'] = $this->sessionId;

        $response = $this->httpClient->request('POST', $this->endpoint, [
            'headers' => $headers,
            'json' => [
                'jsonrpc' => '2.0',
                'id' => 2,
                'method' => $method,
                'params' => $params,
            ],
        ]);

        return $response->toArray();
    }

    private function getAuthHeaders(): array
    {
        $headers = [];

        if ($this->apiKey !== null) {
            $headers['X-API-Key'] = $this->apiKey;
        }

        return $headers;
    }
}
