<?php
namespace MageOS\Hreflang\Model\Retriever;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;

class ProductHreflangRetriever implements HreflangRetrieverInterface
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    public function getUrl($identifier, $store)
    {
        try {
            $product = $this->productRepository->getById($identifier, false, $store->getId());
            return $product->setStoreId($store->getId())->getUrlModel()->getUrlInStore($product, ['_escape' => true]);
        } catch (\Exception $e) {
            return "";
        }
    }
}
