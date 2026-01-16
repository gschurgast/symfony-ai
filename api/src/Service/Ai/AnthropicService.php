<?php

declare(strict_types=1);

namespace App\Service\Ai;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class AnthropicService implements AiServiceInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire('%env(ANTHROPIC_API_KEY)%')]
        private readonly string $apiKey,
    ) {
    }

    public function sendMessage(array $messages, array $tools = []): array
    {
        // Convert messages format for Anthropic
        $systemPrompt = '';
        $anthropicMessages = [];

        foreach ($messages as $msg) {
            if ($msg['role'] === 'system') {
                $systemPrompt = $msg['content'];
            } else {
                $anthropicMessages[] = $msg;
            }
        }

        // Convert tools to Anthropic format
        $anthropicTools = [];
        foreach ($tools as $tool) {
            $anthropicTools[] = [
                'name' => $tool['function']['name'],
                'description' => $tool['function']['description'],
                'input_schema' => $tool['function']['parameters'],
            ];
        }

        $payload = [
            'model' => 'claude-sonnet-4-20250514',
            'max_tokens' => 4096,
            'messages' => $anthropicMessages,
        ];

        if ($systemPrompt) {
            $payload['system'] = $systemPrompt;
        }

        if (!empty($anthropicTools)) {
            $payload['tools'] = $anthropicTools;
        }

        $response = $this->httpClient->request('POST', 'https://api.anthropic.com/v1/messages', [
            'headers' => [
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type' => 'application/json',
            ],
            'json' => $payload,
        ]);

        try {
            return $response->toArray();
        } catch (\Exception $e) {
            // Get raw response for debugging
            $content = $response->getContent(false);
            throw new \RuntimeException('Anthropic API error: ' . $content, 0, $e);
        }
    }

    public function hasToolCalls(array $response): bool
    {
        if ($response['stop_reason'] !== 'tool_use') {
            return false;
        }

        foreach ($response['content'] ?? [] as $block) {
            if ($block['type'] === 'tool_use') {
                return true;
            }
        }

        return false;
    }

    public function extractContent(array $response): string
    {
        $text = '';
        foreach ($response['content'] ?? [] as $block) {
            if ($block['type'] === 'text') {
                $text .= $block['text'];
            }
        }
        return $text ?: 'No response';
    }

    public function processWithTools(array $messages, array $tools, callable $toolExecutor): array
    {
        $toolCallsMade = 0;
        $response = $this->sendMessage($messages, $tools);

        // Handle tool calls iteratively
        while ($this->hasToolCalls($response)) {
            $toolResults = [];

            foreach ($response['content'] as $block) {
                if ($block['type'] === 'tool_use') {
                    $toolCallsMade++;
                    $toolResult = $toolExecutor($block['name'], $block['input'] ?? []);
                    $toolResults[] = [
                        'type' => 'tool_result',
                        'tool_use_id' => $block['id'],
                        'content' => json_encode($toolResult),
                    ];
                }
            }

            // Add assistant response and tool results
            $messages[] = ['role' => 'assistant', 'content' => $response['content']];
            $messages[] = ['role' => 'user', 'content' => $toolResults];

            $response = $this->sendMessage($messages, $tools);
        }

        return [
            'content' => $this->extractContent($response),
            'tool_calls_made' => $toolCallsMade,
            'messages' => $messages,
        ];
    }
}
