<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Sitemap;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Sitemap\Model\ResourceModel\Catalog\CategoryFactory;
use Magento\Sitemap\Model\ResourceModel\Catalog\ProductFactory;
use Magento\Sitemap\Model\ResourceModel\Cms\PageFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use MageOS\Hreflang\Model\HreflangCodeResolver;

class HreflangLinksProvider
{
    private const XML_PATH_XDEFAULT_STORE = 'web/seo/hreflang_xdefault_store';

    public function __construct(
        private readonly StoreManagerInterface $storeManager,
        private readonly CategoryFactory $categoryFactory,
        private readonly ProductFactory $productFactory,
        private readonly PageFactory $pageFactory,
        private readonly HreflangCodeResolver $hreflangCodeResolver,
        private readonly ScopeConfigInterface $scopeConfig
    ) {}

    /**
     * Build the full URL path → [locale => absolute URL] map for hreflang injection.
     *
     * @param int $storeId The store whose sitemap is being generated.
     * @return array<string, array<string, string>>
     */
    public function buildMap(int $storeId): array
    {
        $currentStore = $this->storeManager->getStore($storeId);
        $websiteStores = $this->storeManager->getWebsite($currentStore->getWebsiteId())->getStores();

        if (count($websiteStores) <= 1) {
            return [];
        }

        // Load the current store's collections once — used for entity-ID lookups.
        $currentCategories = $this->categoryFactory->create()->getCollection($storeId) ?: [];
        $currentProducts = $this->productFactory->create()->getCollection($storeId) ?: [];
        $currentPages = $this->pageFactory->create()->getCollection($storeId) ?: [];

        $map = [];
        foreach ($websiteStores as $store) {
            $locales = $this->hreflangCodeResolver->getCodesForStore($store);
            $baseUrl = rtrim($store->getBaseUrl(), '/') . '/';

            // Homepage — the StoreUrl item provider emits url='' (empty string).
            foreach ($locales as $locale) {
                $map[''][$locale] = $baseUrl;
            }

            $altCategories = $this->categoryFactory->create()->getCollection($store->getId()) ?: [];
            $altProducts = $this->productFactory->create()->getCollection($store->getId()) ?: [];
            $altPages = $this->pageFactory->create()->getCollection($store->getId()) ?: [];

            $this->mergeEntityType($currentCategories, $altCategories, $baseUrl, $locales, $map);
            $this->mergeEntityType($currentProducts, $altProducts, $baseUrl, $locales, $map);
            $this->mergeEntityType($currentPages, $altPages, $baseUrl, $locales, $map);
        }

        $this->injectXDefault($map, $storeId, $currentCategories, $currentProducts, $currentPages);

        return $map;
    }

    /**
     * Inject x-default entries matched by entity ID against the current store's collections.
     *
     * @param array<string, array<string, string>> $map               URL map (modified in-place).
     * @param int                                  $storeId           Current generation store.
     * @param array<int, object>                   $currentCategories Current store category items.
     * @param array<int, object>                   $currentProducts   Current store product items.
     * @param array<int, object>                   $currentPages      Current store CMS page items.
     */
    private function injectXDefault(
        array &$map,
        int $storeId,
        array $currentCategories,
        array $currentProducts,
        array $currentPages
    ): void {
        $currentStore = $this->storeManager->getStore($storeId);
        $xDefaultStoreId = (string) $this->scopeConfig->getValue(
            self::XML_PATH_XDEFAULT_STORE,
            ScopeInterface::SCOPE_WEBSITE,
            $currentStore->getWebsiteId()
        );

        if ($xDefaultStoreId === '' || $xDefaultStoreId === '0') {
            return;
        }

        try {
            $xDefaultStore = $this->storeManager->getStore((int) $xDefaultStoreId);
        } catch (\Exception) {
            return;
        }

        $xDefaultBaseUrl = rtrim($xDefaultStore->getBaseUrl(), '/') . '/';

        // Homepage x-default.
        $map['']['x-default'] = $xDefaultBaseUrl;

        // Load the x-default store's collections and match by entity ID.
        $xDefaultCategories = $this->categoryFactory->create()->getCollection((int) $xDefaultStoreId) ?: [];
        $xDefaultProducts = $this->productFactory->create()->getCollection((int) $xDefaultStoreId) ?: [];
        $xDefaultPages = $this->pageFactory->create()->getCollection((int) $xDefaultStoreId) ?: [];

        $this->injectXDefaultForCollection($currentCategories, $xDefaultCategories, $xDefaultBaseUrl, $map);
        $this->injectXDefaultForCollection($currentProducts, $xDefaultProducts, $xDefaultBaseUrl, $map);
        $this->injectXDefaultForCollection($currentPages, $xDefaultPages, $xDefaultBaseUrl, $map);
    }

    /**
     * Inject x-default URLs into the map for a single entity type, matched by entity ID.
     *
     * @param array<int, object> $currentCollection Current store items indexed by entity ID.
     * @param array<int, object> $xDefaultCollection x-default store items indexed by entity ID.
     * @param string             $xDefaultBaseUrl    Base URL of the x-default store (trailing slash).
     * @param array<string, array<string, string>> $map URL map (modified in-place).
     */
    private function injectXDefaultForCollection(
        array $currentCollection,
        array $xDefaultCollection,
        string $xDefaultBaseUrl,
        array &$map
    ): void {
        foreach ($currentCollection as $entityId => $currentItem) {
            if (!isset($xDefaultCollection[$entityId])) {
                continue;
            }
            $urlPath = $currentItem->getUrl();
            $xDefaultUrl = $xDefaultBaseUrl . ltrim($xDefaultCollection[$entityId]->getUrl(), '/');
            $map[$urlPath]['x-default'] = $xDefaultUrl;
        }
    }

    /**
     * Merge alternate store URLs into the map, matched by entity ID.
     *
     * @param array<int, object> $currentCollection  Items for the sitemap's own store.
     * @param array<int, object> $altCollection      Items for an alternate store.
     * @param string             $altBaseUrl         Base URL of the alternate store (trailing slash).
     * @param string[]           $locales            Locale codes for the alternate store.
     * @param array<string, array<string, string>> $map URL map (modified in-place).
     */
    private function mergeEntityType(
        array $currentCollection,
        array $altCollection,
        string $altBaseUrl,
        array $locales,
        array &$map
    ): void {
        foreach ($altCollection as $entityId => $altItem) {
            if (!isset($currentCollection[$entityId])) {
                continue;
            }
            $currentUrlPath = $currentCollection[$entityId]->getUrl();
            $altUrl = $altBaseUrl . ltrim($altItem->getUrl(), '/');
            foreach ($locales as $locale) {
                $map[$currentUrlPath][$locale] = $altUrl;
            }
        }
    }
}
