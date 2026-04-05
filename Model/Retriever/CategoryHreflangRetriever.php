<?php

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Layer\Category\FilterableAttributeList;
use Magento\Catalog\Model\Product\ProductList\Toolbar;
use Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Registry;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;

class CategoryHreflangRetriever implements HreflangRetrieverInterface
{
    private const SUBCATEGORY_FILTER_PARAM = 'cat';

    private ?array $filterableAttributeCodes = null;

    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly CategoryUrlPathGenerator $categoryUrlPathGenerator,
        private readonly Registry $registry,
        private readonly HttpRequest $request,
        private readonly FilterableAttributeList $filterableAttributeList
    ) {}

    public function getUrl($identifier, $store): string
    {
        try {
            /** @var Category $category */
            $category = $this->registry->registry('category');
            if (!$category) {
                $category = $this->categoryRepository->get($identifier, $store->getId());
            }
            $path = $this->categoryUrlPathGenerator->getUrlPathWithSuffix($category);
            $baseUrl = $store->getBaseUrl() . $path;

            $queryParams = $this->buildFilteredQueryParams();
            if (!empty($queryParams)) {
                return $baseUrl . '?' . http_build_query($queryParams);
            }
            return $baseUrl;
        } catch (\Exception $e) {
            return "";
        }
    }

    public function buildFilteredQueryParams(): array
    {
        $allowedParams = $this->getAllowedParams();
        $currentParams = $this->request->getParams();

        $filtered = array_intersect_key($currentParams, array_flip($allowedParams));
        ksort($filtered);
        return $filtered;
    }

    public function getAllowedParams(): array
    {
        return array_unique(array_merge(
            [
                Toolbar::PAGE_PARM_NAME,
                Toolbar::ORDER_PARAM_NAME,
                Toolbar::DIRECTION_PARAM_NAME,
                Toolbar::MODE_PARAM_NAME,
                Toolbar::LIMIT_PARAM_NAME,
                self::SUBCATEGORY_FILTER_PARAM,
            ],
            $this->getFilterableAttributeCodes()
        ));
    }

    public function getFilterableAttributeCodes(): array
    {
        if ($this->filterableAttributeCodes === null) {
            $this->filterableAttributeCodes = [];
            foreach ($this->filterableAttributeList->getList() as $attribute) {
                $this->filterableAttributeCodes[] = $attribute->getAttributeCode();
            }
        }
        return $this->filterableAttributeCodes;
    }
}
