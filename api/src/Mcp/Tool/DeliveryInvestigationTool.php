<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'delivery_investigation', description: 'Investigate delivery status by order ID, tracking number, or customer ID. Returns delivery details including status (delivered, awaiting_appointment, lost), carrier info, and any issues.')]
class DeliveryInvestigationTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string|null $order_id The order ID (e.g., ORD001)
     * @param string|null $tracking_number The carrier tracking number
     * @param string|null $customer_id The customer ID to list all their deliveries
     */
    public function __invoke(
        ?string $order_id = null,
        ?string $tracking_number = null,
        ?string $customer_id = null
    ): array {
        if ($order_id) {
            $delivery = $this->dataProvider->getDeliveryByOrderId($order_id);
            if ($delivery) {
                return ['found' => true, 'delivery' => $delivery];
            }
            return ['found' => false, 'message' => "No delivery found for order: {$order_id}"];
        }

        if ($tracking_number) {
            $delivery = $this->dataProvider->getDeliveryByTrackingNumber($tracking_number);
            if ($delivery) {
                return ['found' => true, 'delivery' => $delivery];
            }
            return ['found' => false, 'message' => "No delivery found for tracking: {$tracking_number}"];
        }

        if ($customer_id) {
            $deliveries = $this->dataProvider->getDeliveriesForCustomer($customer_id);
            if (!empty($deliveries)) {
                return ['found' => true, 'delivery_count' => count($deliveries), 'deliveries' => $deliveries];
            }
            return ['found' => false, 'message' => "No deliveries found for customer: {$customer_id}"];
        }

        return ['error' => 'Please provide order_id, tracking_number, or customer_id'];
    }
}
