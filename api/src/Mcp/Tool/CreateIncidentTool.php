<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'create_incident', description: 'Create a new support incident/ticket for a customer')]
class CreateIncidentTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string $customer_id The customer ID (e.g., C001)
     * @param string $subject The subject/title of the incident
     * @param string $description Detailed description of the issue
     * @param string $priority Priority level: low, medium, high, or critical (default: medium)
     */
    public function __invoke(
        string $customer_id,
        string $subject,
        string $description,
        string $priority = 'medium',
    ): array {
        $customer = $this->dataProvider->getCustomerById($customer_id);

        if ($customer === null) {
            return [
                'success' => false,
                'message' => "Customer not found: {$customer_id}",
            ];
        }

        $validPriorities = ['low', 'medium', 'high', 'critical'];
        if (!in_array($priority, $validPriorities, true)) {
            $priority = 'medium';
        }

        $incident = $this->dataProvider->createIncident($customer_id, $subject, $description, $priority);

        return [
            'success' => true,
            'message' => 'Incident created successfully',
            'incident' => $incident,
            'customer_name' => $customer['name'],
        ];
    }
}
