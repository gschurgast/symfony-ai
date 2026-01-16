<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\Ai\AiServiceInterface;
use App\Service\Ai\AnthropicService;
use App\Service\Ai\OpenAiService;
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
        private readonly OpenAiService $openAiService,
        private readonly AnthropicService $anthropicService,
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

            // Build messages
            $messages = [
                ['role' => 'system', 'content' => self::SYSTEM_PROMPT],
            ];

            foreach ($conversationHistory as $msg) {
                $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
            }

            $messages[] = ['role' => 'user', 'content' => $userMessage];

            // Call the appropriate LLM with tool handling
            $aiService = $agentName === 'crm2' ? $this->anthropicService : $this->openAiService;

            $result = $aiService->processWithTools(
                $messages,
                $tools,
                fn(string $name, array $arguments) => $this->mcpService->callTool($name, $arguments)
            );

            $content = $result['content'];
            $toolCallsMade = $result['tool_calls_made'];

            return new JsonResponse([
                'response' => $content,
                'agent' => $agentName,
                'tool_calls_made' => $toolCallsMade,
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
