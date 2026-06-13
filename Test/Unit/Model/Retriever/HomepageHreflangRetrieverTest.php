<?php
declare(strict_types=1);

/**
 * MageOS_Hreflang - Locale identification management for URLs
 *
 * @copyright Copyright (c) MageOS (https://mage-os.org/)
 * @license   https://opensource.org/licenses/MIT MIT License
 */

namespace MageOS\Hreflang\Test\Unit\Model\Retriever;

use Magento\Store\Model\Store;
use MageOS\Hreflang\Model\Retriever\HomepageHreflangRetriever;
use PHPUnit\Framework\TestCase;

class HomepageHreflangRetrieverTest extends TestCase
{
    public function testReturnsStoreBaseUrl(): void
    {
        $store = $this->createMock(Store::class);
        $store->method('getBaseUrl')->willReturn('https://example.com/');

        $retriever = new HomepageHreflangRetriever();
        $this->assertSame('https://example.com/', $retriever->getUrl('', $store));
    }
}
