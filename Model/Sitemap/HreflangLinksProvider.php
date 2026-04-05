<?php
namespace MageOS\Hreflang\Model\Sitemap;

use Magento\Sitemap\Model\ResourceModel\Catalog\CategoryFactory;
use Magento\Sitemap\Model\ResourceModel\Catalog\ProductFactory;
use Magento\Sitemap\Model\ResourceModel\Cms\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use MageOS\Hreflang\Model\HreflangCodeResolver;

class HreflangLinksProvider
{
    public function __construct(
        private readonly StoreManagerInterface $storeManager,
        private readonly CategoryFactory $categoryFactory,
        private readonly ProductFactory $productFactory,
        private readonly PageFactory $pageFactory,
        private readonly HreflangCodeResolver $hreflangCodeResolver
    ) {}

    public function buildMap(int $storeId): array
    {
        $currentStore = $this->storeManager->getStore($storeId);
        $websiteStores = $this->storeManager->getWebsite($currentStore->getWebsiteId())->getStores();

        if (count($websiteStores) <= 1) {
            return [];
        }

        $currentCategories = $this->categoryFactory->create()->getCollection($storeId) ?: [];
        $currentProducts = $this->productFactory->create()->getCollection($storeId) ?: [];
        $currentPages = $this->pageFactory->create()->getCollection($storeId) ?: [];
        $map = [];
        foreach ($websiteStores as $store) {
            $locales = $this->hreflangCodeResolver->getCodesForStore($store);
            $baseUrl = rtrim($store->getBaseUrl(), '/') . '/';

            // Homepage — the StoreUrl sitemap item provider emits url='' (empty string).
            // _getUrl('') in Sitemap prepends the store base URL, producing the same
            // trailing-slash URL we build here, so the map key '' is correct.
            foreach ($locales as $locale) {
                $map[''][$locale] = $baseUrl;
            }

            $this->mergeEntityType(
                $currentCategories,
                $this->categoryFactory->create()->getCollection($store->getId()) ?: [],
                $baseUrl,
                $locales,
                $map
            );
            $this->mergeEntityType(
                $currentProducts,
                $this->productFactory->create()->getCollection($store->getId()) ?: [],
                $baseUrl,
                $locales,
                $map
            );
            $this->mergeEntityType(
                $currentPages,
                $this->pageFactory->create()->getCollection($store->getId()) ?: [],
                $baseUrl,
                $locales,
                $map
            );
        }
        return $map;
    }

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
