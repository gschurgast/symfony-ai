<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'get_invoice_for_customer', description: 'Get all invoices for a specific customer')]
class GetInvoiceForCustomerTool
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

        $invoices = $this->dataProvider->getInvoicesForCustomer($customer_id);
        $totalAmount = array_sum(array_column($invoices, 'amount'));
        $pendingAmount = array_sum(array_column(
            array_filter($invoices, fn($i) => $i['status'] === 'pending'),
            'amount'
        ));

        return [
            'customer' => $customer['name'],
            'customer_id' => $customer_id,
            'invoice_count' => count($invoices),
            'total_amount' => $totalAmount,
            'pending_amount' => $pendingAmount,
            'invoices' => $invoices,
        ];
    }
}
