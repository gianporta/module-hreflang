<?php
declare(strict_types=1);

namespace MageOS\Hreflang\Block\Adminhtml\Form\Field;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Escaper;
use Magento\Framework\View\Helper\SecureHtmlRenderer;

class HreflangMessage extends Field
{
    public function __construct(
        private readonly Escaper $escaper,
        Context $context,
        array $data = [],
        ?SecureHtmlRenderer $secureRenderer = null
    ) {
        parent::__construct($context, $data, $secureRenderer);
    }

    /**
     * @inheritdoc
     */
    protected function _getElementHtml($element): string
    {
        return $this->escaper->escapeHtml($this->getComment());
    }
}
