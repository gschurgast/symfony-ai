<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'find_notice_for_product', description: 'Find product notices/documentation by product ID or product name')]
class FindNoticeForProductTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string $product The product ID (e.g., PROD001) or product name to search for
     */
    public function __invoke(string $product): array
    {
        // Try as product ID first
        $notices = $this->dataProvider->findNoticeForProduct($product);
        $productId = $product;

        // If no notices found, try searching by name
        if (empty($notices)) {
            $productData = $this->dataProvider->getProductByName($product);
            if ($productData !== null) {
                $notices = $this->dataProvider->findNoticeForProduct($productData['id']);
                $productId = $productData['id'];
            }
        }

        if (empty($notices)) {
            return [
                'found' => false,
                'message' => "No notices found for product: {$product}",
                'available_products' => $this->dataProvider->getAllProducts(),
            ];
        }

        return [
            'found' => true,
            'product_id' => $productId,
            'notice_count' => count($notices),
            'notices' => $notices,
        ];
    }
}
