<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\Ai\AiChatService;
use App\Service\Mcp\Endpoint\CrmEndpoint;
use App\Service\Mcp\McpService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
#[Route('/api/chat')]
class ChatController extends AbstractController
{
    private const SYSTEM_PROMPT = <<<PROMPT
You are a helpful CRM assistant for a company. You can help customers with:
- Finding customer information by email, phone, or name
- Listing orders for a customer
- Getting invoice details
- Finding product documentation and notices
- Creating support incidents/tickets
- Investigating delivery status
- Booking delivery appointments

Always be polite and helpful. When you need to look up information, use the available tools.
Respond in the same language as the user's message.
PROMPT;

    public function __construct(
        private readonly McpService $mcpService,
        private readonly AiChatService $aiChatService,
        private readonly CrmEndpoint $crmEndpoint,
    ) {
        // Configure MCP servers
        $this->mcpService->addServer($this->crmEndpoint);
    }

    #[Route('', name: 'chat', methods: ['POST'])]
    public function chat(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userMessage = $data['message'] ?? '';
        $conversationHistory = $data['history'] ?? [];
        $agentName = $data['agent'] ?? 'crm';

        if (empty($userMessage)) {
            return new JsonResponse(['error' => 'Message is required'], Response::HTTP_BAD_REQUEST);
        }

        try {
            // Get all tools from all MCP servers
            $tools = $this->mcpService->getAllTools();

            // Determine provider based on agent name
            $provider = $agentName === 'crm2' ? 'anthropic' : 'openai';

            // Call the AI service with tool handling
            $result = $this->aiChatService->chat(
                userMessage: $userMessage,
                history: $conversationHistory,
                systemPrompt: self::SYSTEM_PROMPT,
                mcpTools: $tools,
                toolExecutor: fn(string $name, array $arguments) => $this->mcpService->callTool($name, $arguments),
                provider: $provider,
            );

            return new JsonResponse([
                'response' => $result['content'],
                'agent' => $agentName,
                'tool_calls_made' => $result['tool_calls_made'],
                'mcp_servers' => $this->mcpService->getServerNames(),
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Failed to process request: ' . $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/servers', name: 'chat_servers', methods: ['GET'])]
    public function servers(): JsonResponse
    {
        return new JsonResponse([
            'servers' => $this->mcpService->getServerNames(),
            'tool_counts' => $this->mcpService->getToolCounts(),
            'tools' => $this->mcpService->getAllTools(),
        ]);
    }
}
