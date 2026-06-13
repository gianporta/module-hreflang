<?php
declare(strict_types=1);
namespace MageOS\Hreflang\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;

class HreflangCodeResolver
{
    /** @var array<int, string[]> In-memory request-scope cache keyed by store ID. */
    private array $cache = [];

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly SerializerInterface $serializer
    ) {}

    /**
     * Return the list of hreflang locale codes configured for the given store.
     *
     * @param Store $store
     * @return string[] Non-empty list of BCP 47 locale tags (e.g. "en-us").
     */
    public function getCodesForStore(Store $store): array
    {
        $storeId = (int) $store->getId();
        if (isset($this->cache[$storeId])) {
            return $this->cache[$storeId];
        }

        $codes = $this->resolveCodesForStore($store);
        $this->cache[$storeId] = $codes;
        return $codes;
    }

    /**
     * Perform the actual config lookup for the given store.
     *
     * @param Store $store
     * @return string[]
     */
    private function resolveCodesForStore(Store $store): array
    {
        if ($this->scopeConfig->isSetFlag(
            'web/seo/use_hreflangs',
            ScopeInterface::SCOPE_STORE,
            $store->getId()
        )) {
            $rawValue = $this->scopeConfig->getValue(
                'web/seo/hreflang',
                ScopeInterface::SCOPE_STORE,
                $store->getId()
            );
            if ($rawValue) {
                $hreflangCodes = $this->serializer->unserialize($rawValue);
                $locales = [];
                foreach ($hreflangCodes as $data) {
                    $locales[] = $this->normalizeCode((string) $data['hreflang']);
                }
                if ($locales) {
                    return $locales;
                }
            }
        }

        $hreflangCode = $this->scopeConfig->getValue(
            'general/locale/code',
            ScopeInterface::SCOPE_STORE,
            $store->getId()
        );
        return [$this->normalizeCode((string) $hreflangCode)];
    }

    /**
     * Convert a locale code to the BCP 47 format used in hreflang attributes.
     *
     * @param string $code E.g. "en_US" → "en-us".
     * @return string
     */
    private function normalizeCode(string $code): string
    {
        return str_replace('_', '-', strtolower($code));
    }
}
