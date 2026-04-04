<?php
namespace MageOS\Hreflang\Api;

use Magento\Store\Model\Store;

interface HreflangRetrieverInterface
{
    public function getUrl($identifier, $store);
}
