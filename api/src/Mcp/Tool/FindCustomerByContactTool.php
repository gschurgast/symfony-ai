<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'find_customer_by_contact', description: 'Find a customer by their contact information (email, phone, or name)')]
class FindCustomerByContactTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string $contact The contact information to search for (email, phone number, or name)
     */
    public function __invoke(string $contact): array
    {
        $customer = $this->dataProvider->findCustomerByContact($contact);

        if ($customer === null) {
            return [
                'found' => false,
                'message' => "No customer found for contact: {$contact}",
            ];
        }

        return [
            'found' => true,
            'customer' => $customer,
        ];
    }
}
