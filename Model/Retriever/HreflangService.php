<?php

namespace MageOS\Hreflang\Model\Retriever;

use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use Magento\Framework\App\Request\Http as HttpRequest;

class HreflangService
{
    public function __construct(
        private readonly HttpRequest $request,
        private readonly array $retrievers
    ) {}

    public function getAlternativeUrl($store): string
    {
        foreach ($this->retrievers as $path => $retriever) {
            if ($this->request->getFullActionName() === $path) {
                if (!$retriever instanceof HreflangRetrieverInterface) {
                    return '';
                }
                return $retriever->getUrl($this->retrieveEntityId($path), $store);
            }
        }
        return '';
    }

    public function retrieveEntityId($path): string
    {
        if ($path === 'cms_page_view') {
            return $this->request->getParam('page_id');
        }
        return $this->request->getParam('id') ?? '';
    }
}
