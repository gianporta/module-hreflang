<?php
namespace MageOS\Hreflang\Block\Adminhtml\Form\Field;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;

class Hreflang extends AbstractFieldArray
{
    protected function _prepareToRender()
    {
        $this->addColumn(
            'hreflang',
            [
                'label' => __('Hreflang value'),
                'class' => 'required-entry'
            ]
        );
        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add new value');
    }
}
