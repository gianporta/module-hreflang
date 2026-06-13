<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;

class HomepageHreflangRetriever implements HreflangRetrieverInterface
{
    /**
     * @inheritdoc
     */
    public function getUrl(string|int $identifier, Store $store): string
    {
        return $store->getBaseUrl();
    }
}
