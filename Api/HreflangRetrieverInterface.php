<?php
namespace MageOS\Hreflang\Api;

interface HreflangRetrieverInterface
{
    public function getUrl($identifier, $store);
}
