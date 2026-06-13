<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Layer\Category\FilterableAttributeList;
use Magento\Catalog\Model\Product\ProductList\Toolbar;
use Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use Psr\Log\LoggerInterface;

class CategoryHreflangRetriever implements HreflangRetrieverInterface
{
    private const SUBCATEGORY_FILTER_PARAM = 'cat';

    private ?array $filterableAttributeCodes = null;

    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly CategoryUrlPathGenerator $categoryUrlPathGenerator,
        private readonly HttpRequest $request,
        private readonly FilterableAttributeList $filterableAttributeList,
        private readonly LoggerInterface $logger
    ) {}

    /**
     * @inheritdoc
     */
    public function getUrl(string|int $identifier, Store $store): string
    {
        try {
            $category = $this->categoryRepository->get((int) $identifier, $store->getId());
            $path = $this->categoryUrlPathGenerator->getUrlPathWithSuffix($category);
            $baseUrl = $store->getBaseUrl() . $path;

            $queryParams = $this->buildFilteredQueryParams();
            if (!empty($queryParams)) {
                return $baseUrl . '?' . http_build_query($queryParams);
            }
            return $baseUrl;
        } catch (NoSuchEntityException) {
            return '';
        } catch (LocalizedException $e) {
            $this->logger->error(
                'MageOS_Hreflang: failed to retrieve category URL',
                ['identifier' => $identifier, 'store_id' => $store->getId(), 'exception' => $e->getMessage()]
            );
            return '';
        }
    }

    /**
     * Return only the whitelisted query parameters from the current request, sorted canonically.
     *
     * @return array<string, mixed>
     */
    private function buildFilteredQueryParams(): array
    {
        $allowedParams = $this->getAllowedParams();
        $currentParams = $this->request->getParams();

        $filtered = array_intersect_key($currentParams, array_flip($allowedParams));
        ksort($filtered);
        return $filtered;
    }

    /**
     * Return the full list of parameter names allowed in a category hreflang URL.
     *
     * @return string[]
     */
    private function getAllowedParams(): array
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

    /**
     * Return the attribute codes of all filterable attributes (lazy, cached per request).
     *
     * @return string[]
     */
    private function getFilterableAttributeCodes(): array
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
