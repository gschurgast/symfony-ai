<?php

declare(strict_types=1);

namespace App\Service\Ai;

interface AiServiceInterface
{
    /**
     * Send a message to the AI service with optional tools.
     *
     * @param array $messages The conversation messages
     * @param array $tools The available tools for the AI to use
     * @return array The AI service response
     */
    public function sendMessage(array $messages, array $tools = []): array;

    /**
     * Check if the response contains tool calls that need to be executed.
     *
     * @param array $response The AI service response
     * @return bool True if the response contains tool calls
     */
    public function hasToolCalls(array $response): bool;

    /**
     * Extract the text content from the AI service response.
     *
     * @param array $response The AI service response
     * @return string The extracted text content
     */
    public function extractContent(array $response): string;

    /**
     * Process messages with tools, handling tool calls iteratively.
     *
     * @param array $messages The conversation messages
     * @param array $tools The available tools for the AI to use
     * @param callable $toolExecutor A callable that executes a tool: function(string $name, array $arguments): array
     * @return array Returns ['content' => string, 'tool_calls_made' => int, 'messages' => array]
     */
    public function processWithTools(array $messages, array $tools, callable $toolExecutor): array;
}
