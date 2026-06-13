<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Model;

use Magento\Config\Model\Config\Reader\Source\Deployed\DocumentRoot;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Escaper;
use Magento\Framework\Filesystem;
use Magento\Framework\Module\Dir as ModuleDir;
use Magento\Framework\Stdlib\DateTime;
use Magento\Framework\Stdlib\DateTime\DateTime as DateTimeModel;
use Magento\Sitemap\Helper\Data;
use Magento\Sitemap\Model\ItemProvider\ItemProviderInterface;
use Magento\Sitemap\Model\ResourceModel\Catalog\CategoryFactory;
use Magento\Sitemap\Model\ResourceModel\Catalog\ProductFactory;
use Magento\Sitemap\Model\ResourceModel\Cms\PageFactory;
use Magento\Sitemap\Model\SitemapConfigReaderInterface;
use Magento\Sitemap\Model\SitemapItemInterfaceFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use MageOS\Hreflang\Model\Sitemap\HreflangLinksProvider;

class Sitemap extends \Magento\Sitemap\Model\Sitemap
{
    private const XML_PATH_USE_SITEMAP_HREFLANGS = 'web/seo/use_sitemap_hreflangs';

    private const XHTML_NAMESPACE = 'xmlns:xhtml="http://www.w3.org/1999/xhtml"';

    private const XSL_SOURCE_RELATIVE = 'resources/sitemap/sitemap.xsl';

    public const SITEMAP_XSL_URL = '/media/sitemap/sitemap.xsl';

    private const XSL_PUB_RELATIVE = 'media/sitemap/sitemap.xsl';

    private ?array $hreflangMap = null;

    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        Escaper $escaper,
        Data $sitemapData,
        Filesystem $filesystem,
        CategoryFactory $categoryFactory,
        ProductFactory $productFactory,
        PageFactory $cmsFactory,
        DateTimeModel $modelDate,
        StoreManagerInterface $storeManager,
        \Magento\Framework\App\RequestInterface $request,
        DateTime $dateTime,
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly HreflangLinksProvider $hreflangLinksProvider,
        private readonly ModuleDir $moduleDir,
        ?\Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        ?\Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = [],
        ?DocumentRoot $documentRoot = null,
        ?ItemProviderInterface $itemProvider = null,
        ?SitemapConfigReaderInterface $configReader = null,
        ?SitemapItemInterfaceFactory $sitemapItemFactory = null
    ) {
        parent::__construct(
            $context,
            $registry,
            $escaper,
            $sitemapData,
            $filesystem,
            $categoryFactory,
            $productFactory,
            $cmsFactory,
            $modelDate,
            $storeManager,
            $request,
            $dateTime,
            $resource,
            $resourceCollection,
            $data,
            $documentRoot,
            $itemProvider,
            $configReader,
            $sitemapItemFactory
        );
    }

    protected function _initSitemapItems(): void
    {

        $this->deployXsl();

        parent::_initSitemapItems();

        if (!$this->isSitemapHreflangEnabled()) {
            return;
        }

        $xhtmlNs = $this->isSitemapHreflangEnabled()
            ? ' ' . self::XHTML_NAMESPACE
            : '';

        // Take full ownership of the urlset open tag so no vendor patch is needed.
        $this->_tags[self::TYPE_URL][self::OPEN_TAG_KEY] =
            '<?xml version="1.0" encoding="UTF-8"?>' .
            '<?xml-stylesheet type="text/xsl" href="' . self::SITEMAP_XSL_URL . '"?>' .
            PHP_EOL .
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' .
            ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"' .
            $xhtmlNs . '>' .
            PHP_EOL;

        $this->hreflangMap = $this->hreflangLinksProvider->buildMap((int) $this->getStoreId());
    }

    protected function _getSitemapRow(
        $url,
        $lastmod = null,
        $changefreq = null,
        $priority = null,
        $images = null
    ): string {
        $xml = parent::_getSitemapRow($url, $lastmod, $changefreq, $priority, $images);

        if ($this->hreflangMap === null) {
            return $xml;
        }

        $hreflangLinks = $this->hreflangMap[$url] ?? [];

        $transport = new DataObject([
            'hreflang_links' => $hreflangLinks,
            'url'            => $url,
            'store_id'       => $this->getStoreId(),
        ]);

        $this->_eventManager->dispatch(
            'mageos_hreflang_sitemap_row_prepare',
            ['transport' => $transport, 'sitemap' => $this]
        );

        $hreflangLinks = $transport->getData('hreflang_links');

        if (empty($hreflangLinks)) {
            return $xml;
        }

        $hreflangXml = '';
        foreach ($hreflangLinks as $locale => $hreflangUrl) {
            $hreflangXml .= sprintf(
                '<xhtml:link rel="alternate" hreflang="%s" href="%s"/>',
                $this->_escaper->escapeHtmlAttr((string) $locale),
                $this->_escaper->escapeUrl((string) $hreflangUrl)
            );
        }

        return str_replace('</url>', $hreflangXml . '</url>', $xml);
    }

    /**
     * Deploy the module's XSL stylesheet
     */
    private function deployXsl(): void
    {
        $sourcePath = $this->moduleDir->getDir('MageOS_Hreflang') . '/' . self::XSL_SOURCE_RELATIVE;

        if (!is_readable($sourcePath)) {
            return;
        }

        $xslContent = file_get_contents($sourcePath);
        if ($xslContent === false) {
            return;
        }

        $targetDir = dirname(self::XSL_PUB_RELATIVE);
        if (!$this->_directory->isExist($targetDir)) {
            $this->_directory->create($targetDir);
        }

        // Skip write when content is already up-to-date.
        if ($this->_directory->isExist(self::XSL_PUB_RELATIVE)) {
            $existing = $this->_directory->readFile(self::XSL_PUB_RELATIVE);
            if ($existing === $xslContent) {
                return;
            }
        }

        $this->_directory->writeFile(self::XSL_PUB_RELATIVE, $xslContent);
    }

    private function isSitemapHreflangEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_USE_SITEMAP_HREFLANGS,
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );
    }
}
