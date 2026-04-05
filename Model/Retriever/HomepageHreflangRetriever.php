<?php

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;

class HomepageHreflangRetriever implements HreflangRetrieverInterface
{
    public function getUrl($identifier, $store): string
    {
        return $store->getBaseUrl();
    }
}
