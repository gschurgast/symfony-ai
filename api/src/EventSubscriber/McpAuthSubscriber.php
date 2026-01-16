<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Protects the MCP endpoint with API Key authentication
 */
class McpAuthSubscriber implements EventSubscriberInterface
{
    public function __construct(
        #[Autowire('%env(MCP_API_KEY)%')]
        private readonly string $mcpApiKey,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 10],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $path = $request->getPathInfo();

        // Only protect /_mcp endpoint
        if (!str_starts_with($path, '/_mcp')) {
            return;
        }

        $apiKey = $request->headers->get('X-API-Key');

        if ($apiKey !== $this->mcpApiKey) {
            $event->setResponse(new JsonResponse(
                ['error' => 'Unauthorized - Invalid or missing API key'],
                Response::HTTP_UNAUTHORIZED
            ));
        }
    }
}
