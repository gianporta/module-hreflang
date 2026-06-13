<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Api;

use Magento\Store\Model\Store;

/**
 * @api
 */
interface HreflangRetrieverInterface
{
    /**
     * Retrieve the hreflang URL for the given entity identifier in the given store.
     *
     * @param string|int $identifier Entity ID or string identifier (e.g. page_id, category id).
     * @param Store      $store      Target store to build the URL for.
     * @return string The resolved URL, or empty string when not applicable.
     */
    public function getUrl(string|int $identifier, Store $store): string;
}
