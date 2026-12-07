<?php
/**
 * Best Seller Module
 *
 * @category    QaisarSatti
 * @package     QaisarSatti_BestSeller
 * @author      Muhammad Qaisar Satti
 * @Email       qaisarssatti@gmail.com
 *
 */
namespace QaisarSatti\BestSeller\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const BESTSELLER_MODULE_ENABLED = 'qaisarsatti_bestseller/general/enabled';
    const BESTSELLER_TITLE          = 'qaisarsatti_bestseller/general/product_tile';
    const BESTSELLER_HOME_ENABLED   = 'qaisarsatti_bestseller/general/home_enabled';
    const BESTSELLER_HOME_TITLE     = 'qaisarsatti_bestseller/general/home_title';
    const BESTSELLER_HOME_SHOW      = 'qaisarsatti_bestseller/general/home_product_show';


    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
    }
    public function getEnabled()
    {
        return $this->scopeConfig->getValue(
            self::BESTSELLER_MODULE_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getTitle()
    {
        return$this->scopeConfig->getValue(
            self::BESTSELLER_TITLE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getHomeEnabled()
    {
        return $this->scopeConfig->getValue(
            self::BESTSELLER_HOME_TITLE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getHomeTitle()
    {
        return$this->scopeConfig->getValue(
            self::BESTSELLER_HOME_TITLE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getNoProductShown()
    {
        return $this->scopeConfig->getValue(
            self::BESTSELLER_HOME_SHOW,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    
}
