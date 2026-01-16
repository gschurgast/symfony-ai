<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'list_orders_for_customer', description: 'List all orders for a specific customer')]
class ListOrdersForCustomerTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string $customer_id The customer ID (e.g., C001)
     */
    public function __invoke(string $customer_id): array
    {
        $customer = $this->dataProvider->getCustomerById($customer_id);

        if ($customer === null) {
            return [
                'found' => false,
                'message' => "Customer not found: {$customer_id}",
            ];
        }

        $orders = $this->dataProvider->listOrdersForCustomer($customer_id);

        return [
            'customer' => $customer['name'],
            'customer_id' => $customer_id,
            'order_count' => count($orders),
            'orders' => $orders,
        ];
    }
}
