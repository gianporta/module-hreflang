<?php
namespace MageOS\Hreflang\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;

class HreflangCodeResolver
{
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly SerializerInterface $serializer
    ) {}

    public function getCodesForStore(Store $store): array
    {
        if ($this->scopeConfig->isSetFlag(
            'web/seo/use_hreflangs',
            ScopeInterface::SCOPE_STORE,
            $store->getId()
        )) {
            $rawValue = $this->scopeConfig->getValue(
                'web/seo/hreflang',
                ScopeInterface::SCOPE_STORE,
                $store->getId()
            );
            if ($rawValue) {
                $hreflangCodes = $this->serializer->unserialize($rawValue);
                $locales = [];
                foreach ($hreflangCodes as $data) {
                    $locales[] = str_replace('_', '-', strtolower($data['hreflang']));
                }
                return $locales;
            }
        }

        $hreflangCode = $this->scopeConfig->getValue(
            'general/locale/code',
            ScopeInterface::SCOPE_STORE,
            $store->getId()
        );
        return [str_replace('_', '-', strtolower($hreflangCode))];
    }
}
