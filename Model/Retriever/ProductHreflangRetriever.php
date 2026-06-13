<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use Psr\Log\LoggerInterface;

class ProductHreflangRetriever implements HreflangRetrieverInterface
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly LoggerInterface $logger
    ) {}

    /**
     * @inheritdoc
     */
    public function getUrl(string|int $identifier, Store $store): string
    {
        try {
            $product = $this->productRepository->getById((int) $identifier, false, $store->getId());
            $product->setStoreId($store->getId());
            return $product->getUrlModel()->getUrlInStore($product);
        } catch (NoSuchEntityException) {
            return '';
        } catch (LocalizedException $e) {
            $this->logger->error(
                'MageOS_Hreflang: failed to retrieve product URL',
                ['identifier' => $identifier, 'store_id' => $store->getId(), 'exception' => $e->getMessage()]
            );
            return '';
        }
    }
}
