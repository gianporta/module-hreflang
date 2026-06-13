<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model\ResourceModel\Cms;

use Magento\Cms\Api\Data\PageInterface;
use Magento\Cms\Model\ResourceModel\Page as CmsPageResource;
use Magento\Framework\DB\Select;
use Magento\Framework\EntityManager\MetadataPool;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;

class Page
{
    public function __construct(
        private readonly CmsPageResource $pageResource,
        private readonly MetadataPool $metadataPool
    ) {}

    /**
     * Look up a CMS page ID by its hreflang meta_identifier value for a given store.
     *
     * @param string $identifier The meta_identifier value to search for.
     * @param int    $storeId    Target store ID.
     * @return string The matching page_id or empty string when not found.
     * @throws LocalizedException
     */
    public function getPageIdByHreflangIdentifier(string $identifier, int $storeId): string
    {
        $stores = [Store::DEFAULT_STORE_ID, $storeId];
        $select = $this->buildSelectByMetaIdentifier($identifier, $stores, 1);
        $select->reset(Select::COLUMNS)
            ->columns('cp.' . PageInterface::PAGE_ID)
            ->order('cps.store_id DESC')
            ->limit(1);

        return (string) $this->pageResource->getConnection()->fetchOne($select);
    }

    /**
     * Build a SELECT statement filtered by meta_identifier and store(s).
     *
     * @param string   $identifier The meta_identifier value.
     * @param int[]    $stores     List of store IDs to include.
     * @param int|null $isActive   When provided, filters by is_active flag.
     * @return Select
     * @throws LocalizedException
     */
    private function buildSelectByMetaIdentifier(string $identifier, array $stores, ?int $isActive = null): Select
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
            ->where('cps.store_id IN (?)', $stores);

        if ($isActive !== null) {
            $select->where('cp.is_active = ?', $isActive);
        }

        return $select;
    }
}
