<?php
namespace MageOS\Hreflang\Model\Retriever;

use Magento\Cms\Api\Data\PageInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Model\ResourceModel\Page as PageResource;
use Magento\CmsUrlRewrite\Model\CmsPageUrlPathGenerator;
use Magento\Framework\DB\Select;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use Magento\Framework\EntityManager\MetadataPool;

class CmsPageHreflangRetriever implements HreflangRetrieverInterface
{

    const HREFLANG_IDENTIFIER = 'meta_identifier';

    public function __construct(
        private readonly PageRepositoryInterface $pageRepository,
        private readonly CmsPageUrlPathGenerator $cmsPageUrlPathGenerator,
        private readonly PageResource $pageResource,
        private readonly MetadataPool $metadataPool
    ) {}

    public function getUrl($identifier, $store): string
    {
        try {
            $page = $this->pageRepository->getById($identifier);
            if ($page->getData(self::HREFLANG_IDENTIFIER)) {
                $pageId = $this->checkHreflangIdentifier($page->getData(self::HREFLANG_IDENTIFIER), $store->getId());
                $page = $this->pageRepository->getById($pageId);
            }
            $path = $this->cmsPageUrlPathGenerator->getUrlPath($page);
            return $store->getBaseUrl() . $path;
        } catch (\Exception $e) {
            return "";
        }
    }

    /**
     * @param $identifier
     * @param $storeId
     * @return string
     * @throws LocalizedException
     */
    public function checkHreflangIdentifier($identifier, $storeId): string
    {
        $stores = [Store::DEFAULT_STORE_ID, $storeId];
        $select = $this->getLoadByMetaIdentifierSelect($identifier, $stores, 1);
        $select->reset(Select::COLUMNS)
            ->columns('cp.' . self::HREFLANG_IDENTIFIER)
            ->order('cps.store_id DESC')
            ->limit(1);

        return $this->pageResource->getConnection()->fetchOne($select);
    }

    /**
     * @param $identifier
     * @param $store
     * @param $isActive
     * @return Select
     * @throws LocalizedException
     */
    protected function getLoadByMetaIdentifierSelect($identifier, $store, $isActive = null): Select
    {
        $entityMetadata = $this->metadataPool->getMetadata(PageInterface::class);
        $linkField = $entityMetadata->getLinkField();

        $select = $this->pageResource->getConnection()->select()
            ->from(['cp' => $this->pageResource->getMainTable()])
            ->join(
                ['cps' => $this->pageResource->getTable('cms_page_store')],
                'cp.' . $linkField . ' = cps.' . $linkField,
                []
            )
            ->where('cp.meta_identifier = ?', $identifier)
            ->where('cps.store_id IN (?)', $store);

        if ($isActive !== null) {
            $select->where('cp.is_active = ?', $isActive);
        }

        return $select;
    }
}
