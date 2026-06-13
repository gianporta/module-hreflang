<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Test\Unit\Model\Retriever;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Store\Model\Store;
use MageOS\Hreflang\Api\HreflangRetrieverInterface;
use MageOS\Hreflang\Model\Retriever\HreflangService;
use PHPUnit\Framework\TestCase;

class HreflangServiceTest extends TestCase
{
    private HttpRequest $request;
    private HreflangRetrieverInterface $retriever;
    private Store $store;

    protected function setUp(): void
    {
        $this->request = $this->createMock(HttpRequest::class);
        $this->retriever = $this->createMock(HreflangRetrieverInterface::class);
        $this->store = $this->createMock(Store::class);
    }

    public function testReturnsUrlFromMatchingRetriever(): void
    {
        $this->request->method('getFullActionName')->willReturn('catalog_product_view');
        $this->request->method('getParam')->with('id')->willReturn('42');

        $this->retriever->expects($this->once())
            ->method('getUrl')
            ->with('42', $this->store)
            ->willReturn('https://example.com/product.html');

        $service = new HreflangService($this->request, [
            'catalog_product_view' => $this->retriever,
        ]);

        $this->assertSame('https://example.com/product.html', $service->getAlternativeUrl($this->store));
    }

    public function testReturnsEmptyStringWhenNoMatchingAction(): void
    {
        $this->request->method('getFullActionName')->willReturn('some_other_action');

        $service = new HreflangService($this->request, [
            'catalog_product_view' => $this->retriever,
        ]);

        $this->assertSame('', $service->getAlternativeUrl($this->store));
    }

    public function testReturnsEmptyStringWhenRetrieverIsNotInterface(): void
    {
        $this->request->method('getFullActionName')->willReturn('catalog_category_view');

        $service = new HreflangService($this->request, [
            'catalog_category_view' => new \stdClass(),
        ]);

        $this->assertSame('', $service->getAlternativeUrl($this->store));
    }

    public function testUsesCmsPageIdParamForCmsPageView(): void
    {
        $this->request->method('getFullActionName')->willReturn('cms_page_view');
        $this->request->method('getParam')
            ->with('page_id')
            ->willReturn('7');

        $this->retriever->expects($this->once())
            ->method('getUrl')
            ->with('7', $this->store)
            ->willReturn('https://example.com/about.html');

        $service = new HreflangService($this->request, [
            'cms_page_view' => $this->retriever,
        ]);

        $this->assertSame('https://example.com/about.html', $service->getAlternativeUrl($this->store));
    }

    public function testReturnsEmptyStringWithNoRetrievers(): void
    {
        $this->request->method('getFullActionName')->willReturn('cms_index_index');

        $service = new HreflangService($this->request);

        $this->assertSame('', $service->getAlternativeUrl($this->store));
    }
}
