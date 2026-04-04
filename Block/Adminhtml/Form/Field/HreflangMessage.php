<?php
namespace MageOS\Hreflang\Block\Adminhtml\Form\Field;

use Magento\Config\Block\System\Config\Form\Field;

class HreflangMessage extends Field
{
    protected function _getElementHtml($element)
    {
        return $this->getComment();
    }
}
