<?php
namespace MageOS\Hreflang\ViewModel;

use Magento\Store\Model\ScopeInterface as StoreScopeInterface;
use MageOS\Hreflang\Model\Retriever\HreflangService;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;

class Hreflang implements ArgumentInterface
{
    public function __construct(
        private readonly HreflangService $alternativeUrlService,
        private readonly StoreManagerInterface $storeManager,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly SerializerInterface $serializer
    ) {}


    public function getAlternativeUrls()
    {
        $data = [];
        foreach ($this->getStores() as $store) {
            $url = $this->getStoreUrl($store);
            if ($url) {
                if (!is_array($this->getHreflangCode($store))) {
                    $data[$this->getHreflangCode($store)] = $url;
                } else {
                    foreach($this->getHreflangCode($store) as $hreflangCode) {
                        $data[$hreflangCode] = $url;
                    }
                }
            }
        }
        return $data;
    }

    private function getStoreUrl($store)
    {
        return $this->alternativeUrlService->getAlternativeUrl($store);
    }

    private function getHreflangCode($store)
    {
        if ($this->scopeConfig->isSetFlag('web/seo/use_hreflangs', StoreScopeInterface::SCOPE_STORE, $store->getId())) {
            $locales = [];
            $hreflangCode = $this->serializer->unserialize(
                $this->scopeConfig->getValue(
                    'web/seo/hreflang',
                    StoreScopeInterface::SCOPE_STORE,
                    $store->getId()
                )
            );
            foreach ($hreflangCode as $hreflangCodeData) {
                $locales[] = str_replace('_', '-', strtolower($hreflangCodeData["hreflang"]));;
            }
            return $locales;
        } else {
            $hreflangCode = $this->scopeConfig->getValue(
                'general/locale/code',
                StoreScopeInterface::SCOPE_STORE, $store->getId()
            );
        }
        return str_replace('_', '-', strtolower($hreflangCode));
    }

    private function getStores()
    {
        $currentStore = $this->storeManager->getStore();
        return $this->storeManager->getWebsite($currentStore->getWebsiteId())->getStores();
    }
}
