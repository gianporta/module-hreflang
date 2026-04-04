<?php

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Store\Model\StoreManagerInterface;

class HreflangService
{
    public function __construct(
        private readonly HttpRequest $request,
        private readonly StoreManagerInterface $storeManager,
        private readonly array $retrievers
    ) {}
    public function getAlternativeUrl($store)
    {
        foreach ($this->retrievers as $path => $retriever) {
            if ($this->request->getFullActionName() === $path) {
                if ($retriever !== false) {
                    $id = $this->retrieveEntityId($path);
                    return $retriever->getUrl($id, $store);
                } else {
                    return $this->storeManager->getStore($store->getId())->getBaseUrl();
                }
            }
        }
        return '';
    }

    public function retrieveEntityId($path): string
    {
        if ($path === "cms_page_view") {
            return $this->request->getParam('page_id');
        }
        return $this->request->getParam('id');
    }
}
