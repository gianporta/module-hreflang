<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Test\Unit\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Model\HreflangCodeResolver;
use PHPUnit\Framework\TestCase;

class HreflangCodeResolverTest extends TestCase
{
    private ScopeConfigInterface $scopeConfig;
    private SerializerInterface $serializer;
    private HreflangCodeResolver $resolver;

    protected function setUp(): void
    {
        $this->scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $this->serializer = $this->createMock(SerializerInterface::class);
        $this->resolver = new HreflangCodeResolver($this->scopeConfig, $this->serializer);
    }

    public function testFallsBackToLocaleCodeWhenFeatureDisabled(): void
    {
        $store = $this->createStoreMock(1);

        $this->scopeConfig->method('isSetFlag')
            ->with('web/seo/use_hreflangs', ScopeInterface::SCOPE_STORE, 1)
            ->willReturn(false);

        $this->scopeConfig->method('getValue')
            ->with('general/locale/code', ScopeInterface::SCOPE_STORE, 1)
            ->willReturn('en_US');

        $codes = $this->resolver->getCodesForStore($store);

        $this->assertSame(['en-us'], $codes);
    }

    public function testReturnsCustomCodesWhenFeatureEnabled(): void
    {
        $store = $this->createStoreMock(2);

        $this->scopeConfig->method('isSetFlag')
            ->with('web/seo/use_hreflangs', ScopeInterface::SCOPE_STORE, 2)
            ->willReturn(true);

        $this->scopeConfig->method('getValue')
            ->with('web/seo/hreflang', ScopeInterface::SCOPE_STORE, 2)
            ->willReturn('[{"hreflang":"en-GB"},{"hreflang":"en-US"}]');

        $this->serializer->method('unserialize')
            ->willReturn([['hreflang' => 'en-GB'], ['hreflang' => 'en-US']]);

        $codes = $this->resolver->getCodesForStore($store);

        $this->assertSame(['en-gb', 'en-us'], $codes);
    }

    public function testNormalizesUnderscoreToHyphenAndLowercase(): void
    {
        $store = $this->createStoreMock(3);

        $this->scopeConfig->method('isSetFlag')->willReturn(false);
        $this->scopeConfig->method('getValue')->willReturn('pt_BR');

        $codes = $this->resolver->getCodesForStore($store);

        $this->assertSame(['pt-br'], $codes);
    }

    public function testResultIsCachedPerStore(): void
    {
        $store = $this->createStoreMock(4);

        $this->scopeConfig->expects($this->once())
            ->method('isSetFlag')
            ->willReturn(false);

        $this->scopeConfig->expects($this->once())
            ->method('getValue')
            ->willReturn('de_DE');

        // Call twice — config should only be read once.
        $this->resolver->getCodesForStore($store);
        $codes = $this->resolver->getCodesForStore($store);

        $this->assertSame(['de-de'], $codes);
    }

    private function createStoreMock(int $id): Store
    {
        $store = $this->createMock(Store::class);
        $store->method('getId')->willReturn($id);
        return $store;
    }
}
