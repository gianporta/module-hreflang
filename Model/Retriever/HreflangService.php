<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Retriever;

use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use MageOS\Hreflang\Api\HreflangServiceInterface;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Store\Model\Store;

class HreflangService implements HreflangServiceInterface
{
    /**
     * @param HttpRequest                $request    Current HTTP request.
     * @param HreflangRetrieverInterface[] $retrievers Map of full action name to retriever.
     */
    public function __construct(
        private readonly HttpRequest $request,
        private readonly array $retrievers = []
    ) {}

    /**
     * @inheritdoc
     */
    public function getAlternativeUrl(Store $store): string
    {
        foreach ($this->retrievers as $actionName => $retriever) {
            if ($this->request->getFullActionName() !== $actionName) {
                continue;
            }
            if (!$retriever instanceof HreflangRetrieverInterface) {
                return '';
            }
            return $retriever->getUrl($this->resolveEntityId($actionName), $store);
        }
        return '';
    }

    /**
     * Resolve the entity identifier for the current request based on the action name.
     *
     * @param string $actionName Full action name (e.g. "catalog_product_view").
     * @return string Entity ID or empty string.
     */
    private function resolveEntityId(string $actionName): string
    {
        if ($actionName === 'cms_page_view') {
            return (string) ($this->request->getParam('page_id') ?? '');
        }
        return (string) ($this->request->getParam('id') ?? '');
    }
}
