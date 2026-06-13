<?php
declare(strict_types=1);

namespace MageOS\Hreflang\ViewModel;

use MageOS\Hreflang\Api\HreflangServiceInterface;
use MageOS\Hreflang\Model\HreflangCodeResolver;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Event\ManagerInterface as EventManagerInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface as StoreScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class Hreflang implements ArgumentInterface
{
    private const XML_PATH_XDEFAULT_STORE = 'web/seo/hreflang_xdefault_store';

    public function __construct(
        private readonly HreflangServiceInterface $hreflangService,
        private readonly StoreManagerInterface $storeManager,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly HreflangCodeResolver $hreflangCodeResolver,
        private readonly EventManagerInterface $eventManager
    ) {}

    /**
     * Return a map of hreflang code => URL for all applicable stores.
     *
     * @return array<string, string>
     */
    public function getAlternativeUrls(): array
    {
        $data = [];
        foreach ($this->getStores() as $store) {
            $url = $this->hreflangService->getAlternativeUrl($store);
            if (!$url) {
                continue;
            }
            $codes = $this->hreflangCodeResolver->getCodesForStore($store);
            foreach ($codes as $code) {
                $data[$code] = $url;
            }
        }

        $xDefaultUrl = $this->resolveXDefaultUrl();
        if ($xDefaultUrl) {
            $data['x-default'] = $xDefaultUrl;
        }

        $transport = new DataObject(['urls' => $data]);
        $this->eventManager->dispatch(
            'mageos_hreflang_alternative_urls_after',
            ['transport' => $transport]
        );

        return $transport->getData('urls') ?? [];
    }

    /**
     * Resolve the x-default URL from the configured store, if any.
     *
     * @return string The x-default URL, or empty string when not configured.
     */
    private function resolveXDefaultUrl(): string
    {
        $currentStore = $this->storeManager->getStore();
        $xDefaultStoreId = (string) $this->scopeConfig->getValue(
            self::XML_PATH_XDEFAULT_STORE,
            StoreScopeInterface::SCOPE_WEBSITE,
            $currentStore->getWebsiteId()
        );

        if ($xDefaultStoreId === '' || $xDefaultStoreId === '0') {
            return '';
        }

        try {
            $xDefaultStore = $this->storeManager->getStore((int) $xDefaultStoreId);
            return $this->hreflangService->getAlternativeUrl($xDefaultStore);
        } catch (\Exception) {
            return '';
        }
    }

    /**
     * Return all stores belonging to the current website.
     *
     * @return \Magento\Store\Model\Store[]
     */
    private function getStores(): array
    {
        $currentStore = $this->storeManager->getStore();
        return $this->storeManager->getWebsite($currentStore->getWebsiteId())->getStores();
    }
}
