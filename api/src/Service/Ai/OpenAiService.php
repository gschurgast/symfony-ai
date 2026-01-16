<?php

declare(strict_types=1);

namespace App\Service\Ai;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenAiService implements AiServiceInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire('%env(OPENAI_API_KEY)%')]
        private readonly string $apiKey,
    ) {
    }

    public function sendMessage(array $messages, array $tools = []): array
    {
        $payload = [
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
        ];

        if (!empty($tools)) {
            $payload['tools'] = $tools;
            $payload['tool_choice'] = 'auto';
        }

        $response = $this->httpClient->request('POST', 'https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'json' => $payload,
        ]);

        return $response->toArray();
    }

    public function hasToolCalls(array $response): bool
    {
        return isset($response['choices'][0]['message']['tool_calls']);
    }

    public function extractContent(array $response): string
    {
        return $response['choices'][0]['message']['content'] ?? 'No response';
    }

    public function processWithTools(array $messages, array $tools, callable $toolExecutor): array
    {
        $toolCallsMade = 0;
        $response = $this->sendMessage($messages, $tools);

        // Handle tool calls iteratively
        while ($this->hasToolCalls($response)) {
            $assistantMessage = $response['choices'][0]['message'];
            $messages[] = $assistantMessage;

            foreach ($assistantMessage['tool_calls'] as $toolCall) {
                $toolCallsMade++;
                $functionName = $toolCall['function']['name'];
                $arguments = json_decode($toolCall['function']['arguments'], true) ?? [];

                $toolResult = $toolExecutor($functionName, $arguments);

                $messages[] = [
                    'role' => 'tool',
                    'tool_call_id' => $toolCall['id'],
                    'content' => json_encode($toolResult),
                ];
            }

            $response = $this->sendMessage($messages, $tools);
        }

        return [
            'content' => $this->extractContent($response),
            'tool_calls_made' => $toolCallsMade,
            'messages' => $messages,
        ];
    }
}
