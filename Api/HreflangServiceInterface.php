<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Api;

use Magento\Store\Model\Store;

/**
 * @api
 */
interface HreflangServiceInterface
{
    /**
     * Get the hreflang alternative URL for the current page in the given store.
     *
     * @param Store $store
     * @return string Empty string when no URL can be determined.
     */
    public function getAlternativeUrl(Store $store): string;
}
