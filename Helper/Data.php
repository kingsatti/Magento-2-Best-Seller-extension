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


    private $resource;

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Framework\App\ResourceConnection $resource
    ) {
        $this->resource = $resource;
        parent::__construct($context);
    }

    /**
     * Product IDs of the store's best sellers, most units sold first.
     * Reads Magento's bestseller report, which cron refreshes nightly
     * (or Reports > Refresh Statistics).
     */
    public function getBestSellerIds($storeId)
    {
        $connection = $this->resource->getConnection();
        $select = $connection->select()
            ->from($this->resource->getTableName('sales_bestsellers_aggregated_yearly'), ['product_id', 'qty' => 'SUM(qty_ordered)'])
            ->where('store_id = ?', (int) $storeId)
            ->group('product_id')
            ->order('qty DESC');
        return array_map('intval', $connection->fetchCol($select));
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
            self::BESTSELLER_HOME_ENABLED,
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
