<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\Retriever;

use Magento\Cms\Api\PageRepositoryInterface;
use Magento\CmsUrlRewrite\Model\CmsPageUrlPathGenerator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use MageOS\Hreflang\Model\ResourceModel\Cms\Page as HreflangCmsPageResource;
use Psr\Log\LoggerInterface;

class CmsPageHreflangRetriever implements HreflangRetrieverInterface
{
    private const HREFLANG_IDENTIFIER = 'meta_identifier';

    public function __construct(
        private readonly PageRepositoryInterface $pageRepository,
        private readonly CmsPageUrlPathGenerator $cmsPageUrlPathGenerator,
        private readonly HreflangCmsPageResource $hreflangCmsPageResource,
        private readonly LoggerInterface $logger
    ) {}

    /**
     * @inheritdoc
     */
    public function getUrl(string|int $identifier, Store $store): string
    {
        try {
            $page = $this->pageRepository->getById($identifier);
            $hreflangIdentifier = $page->getData(self::HREFLANG_IDENTIFIER);

            if ($hreflangIdentifier) {
                $pageId = $this->hreflangCmsPageResource->getPageIdByHreflangIdentifier(
                    $hreflangIdentifier,
                    (int) $store->getId()
                );
                if ($pageId) {
                    $page = $this->pageRepository->getById($pageId);
                }
            }

            $path = $this->cmsPageUrlPathGenerator->getUrlPath($page);
            return $store->getBaseUrl() . $path;
        } catch (NoSuchEntityException) {
            return '';
        } catch (LocalizedException $e) {
            $this->logger->error(
                'MageOS_Hreflang: failed to retrieve CMS page URL',
                ['identifier' => $identifier, 'store_id' => $store->getId(), 'exception' => $e->getMessage()]
            );
            return '';
        }
    }
}
