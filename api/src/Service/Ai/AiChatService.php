<?php

declare(strict_types=1);

namespace App\Service\Ai;

use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\AI\Platform\PlatformInterface;
use Symfony\AI\Platform\Result\ToolCall;
use Symfony\AI\Platform\Result\ToolCallResult;
use Symfony\AI\Platform\Result\TextResult;
use Symfony\AI\Platform\Tool\ExecutionReference;
use Symfony\AI\Platform\Tool\Tool;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class AiChatService
{
    public function __construct(
        #[Autowire(service: 'ai.platform.openai')]
        private readonly PlatformInterface $openAiPlatform,
        #[Autowire(service: 'ai.platform.anthropic')]
        private readonly PlatformInterface $anthropicPlatform,
    ) {
    }

    /**
     * Process a chat request with optional tools
     *
     * @param string $userMessage The user's message
     * @param array $history Conversation history [['role' => 'user'|'assistant', 'content' => '...']]
     * @param string $systemPrompt System prompt for the AI
     * @param array $mcpTools Tools in MCP/OpenAI format
     * @param callable|null $toolExecutor Function to execute tools: fn(string $name, array $args): array
     * @param string $provider 'openai' or 'anthropic'
     * @return array{content: string, tool_calls_made: int}
     */
    public function chat(
        string $userMessage,
        array $history = [],
        string $systemPrompt = '',
        array $mcpTools = [],
        ?callable $toolExecutor = null,
        string $provider = 'openai',
    ): array {
        $platform = $provider === 'anthropic' ? $this->anthropicPlatform : $this->openAiPlatform;
        $model = $provider === 'anthropic' ? 'claude-sonnet-4-20250514' : 'gpt-4o-mini';

        // Build message bag
        $messages = new MessageBag();

        if ($systemPrompt !== '') {
            $messages->add(Message::forSystem($systemPrompt));
        }

        // Add history
        foreach ($history as $msg) {
            if ($msg['role'] === 'user') {
                $messages->add(Message::ofUser($msg['content']));
            } elseif ($msg['role'] === 'assistant') {
                $messages->add(Message::ofAssistant($msg['content']));
            }
        }

        // Add current user message
        $messages->add(Message::ofUser($userMessage));

        // Convert MCP tools to Platform tools
        $tools = $this->convertMcpToolsToPlatformTools($mcpTools);

        // Build options
        $options = [];
        if (!empty($tools)) {
            $options['tools'] = $tools;
        }

        $toolCallsMade = 0;
        $maxIterations = 10; // Prevent infinite loops

        for ($i = 0; $i < $maxIterations; $i++) {
            $deferredResult = $platform->invoke($model, $messages, $options);
            $result = $deferredResult->getResult();

            if ($result instanceof TextResult) {
                return [
                    'content' => $result->getContent(),
                    'tool_calls_made' => $toolCallsMade,
                ];
            }

            if ($result instanceof ToolCallResult && $toolExecutor !== null) {
                $toolCalls = $result->getContent();

                // Add assistant message with tool calls
                $messages->add(Message::ofAssistant(null, $toolCalls));

                // Execute each tool and add results
                foreach ($toolCalls as $toolCall) {
                    $toolCallsMade++;
                    $toolResult = $toolExecutor($toolCall->getName(), $toolCall->getArguments());
                    $messages->add(Message::ofToolCall($toolCall, json_encode($toolResult)));
                }

                // Continue the loop to get the final response
                continue;
            }

            // Unknown result type, return empty
            return [
                'content' => 'No response',
                'tool_calls_made' => $toolCallsMade,
            ];
        }

        return [
            'content' => 'Max iterations reached',
            'tool_calls_made' => $toolCallsMade,
        ];
    }

    /**
     * Convert MCP/OpenAI format tools to Platform Tool objects
     *
     * @param array $mcpTools Tools in format [['type' => 'function', 'function' => ['name' => ..., 'description' => ..., 'parameters' => ...]]]
     * @return Tool[]
     */
    private function convertMcpToolsToPlatformTools(array $mcpTools): array
    {
        $tools = [];

        foreach ($mcpTools as $mcpTool) {
            if (!isset($mcpTool['function'])) {
                continue;
            }

            $function = $mcpTool['function'];
            $name = $function['name'] ?? '';
            $description = $function['description'] ?? '';
            $parameters = $function['parameters'] ?? null;

            if ($name === '') {
                continue;
            }

            // ExecutionReference is required but we handle execution manually
            // Using a placeholder class that won't be called
            $reference = new ExecutionReference(self::class, 'placeholderMethod');

            $tools[] = new Tool($reference, $name, $description, $parameters);
        }

        return $tools;
    }

    /**
     * Placeholder method for ExecutionReference (never actually called)
     */
    public function placeholderMethod(): void
    {
        // This method exists only to satisfy ExecutionReference requirements
        // Actual tool execution is handled by the toolExecutor callback
    }
}
