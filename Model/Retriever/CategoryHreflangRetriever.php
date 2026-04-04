<?php

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Category;
use Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use Magento\Framework\Registry;

class CategoryHreflangRetriever implements HreflangRetrieverInterface
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly CategoryUrlPathGenerator $categoryUrlPathGenerator,
        private readonly Registry $registry
    ) {}

    /**
     * @param int|string $identifier
     * @param Store $store
     * @return string
     */
    public function getUrl($identifier, $store)
    {
        try {
            /** @var Category $category */
            $category = $this->registry->registry('category');
            if (!$category) {
                $category = $this->categoryRepository->get($identifier, $store->getId());
            }
            $path = $this->categoryUrlPathGenerator->getUrlPathWithSuffix($category);
            return $store->getBaseUrl() . $path;
        } catch (\Exception $e) {
            return "";
        }
    }
}
