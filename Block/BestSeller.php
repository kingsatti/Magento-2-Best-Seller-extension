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

namespace QaisarSatti\BestSeller\Block;

class BestSeller extends \Magento\Framework\View\Element\Template
{
    protected $_coreRegistry = null;
    protected $_collectionFactory;
    protected $_productsFactory;
    protected $helper;
    protected $_reviewFactory;
    protected $_imageBuilder;
    protected $productStatus;
    protected $productVisibility;
    private $bestSellers;

   public function __construct(
       \Magento\Framework\View\Element\Template\Context $context,
       \Magento\Framework\Registry $registry,
       \QaisarSatti\BestSeller\Helper\Data $helper,
       \Magento\Sales\Model\ResourceModel\Report\Bestsellers\CollectionFactory $collectionFactory,
        \Magento\Reports\Model\ResourceModel\Product\CollectionFactory $productsFactory,
       \Magento\Catalog\Model\Product\Visibility $productVisibility,
       \Magento\Catalog\Model\Product\Attribute\Source\Status
       $productStatus,
       \Magento\Catalog\Block\Product\ImageBuilder $_imageBuilder,
       \Magento\Review\Model\ReviewFactory $_reviewFactory,
       array $data = []
   ) {
       $this->helper = $helper;
       $this->_collectionFactory = $collectionFactory;
       $this->_coreRegistry = $registry;
       $this->_reviewFactory=$_reviewFactory;
       $this->_imageBuilder=$_imageBuilder;
       $this->productStatus = $productStatus;
       $this->productVisibility = $productVisibility;

       $this->_productsFactory = $productsFactory;
       parent::__construct($context, $data);
   }

   protected function _prepareLayout()
   {
        parent::_prepareLayout();
       $this->pageConfig->getTitle()->set($this->getTitle());

       if ($this->getBestSellerData()) {
            $pager = $this->getLayout()->createBlock('Magento\Theme\Block\Html\Pager','bestseller.pager')->setAvailableLimit(array(5=>5,10=>10,15=>15,20=>20));
            $pager->setLimit($this->getLimits())->setShowPerPage(true);
            $pager->setCollection($this->getBestSellerData());
            $this->setChild('pager', $pager);
            $this->getBestSellerData()->load();
        }
        return $this;
   }
   public function getPagerHtml(){
        return $this->getChildHtml('pager');
    }
    public function getLimits()
    {
        $limit = (int) $this->getRequest()->getParam('limit');
        return in_array($limit, [5, 10, 15, 20], true) ? $limit : 5;
    }

    public function getBestSellerData()
    {
        if ($this->bestSellers === null) {
            $page = max(1, (int) $this->getRequest()->getParam('p'));
            $this->bestSellers = $this->buildBestSellerCollection($this->getLimits(), $page);
        }
        return $this->bestSellers;
    }

    /**
     * Visible, enabled best sellers of this store, most units sold first.
     */
    protected function buildBestSellerCollection($pageSize, $page)
    {
        $storeId = $this->_storeManager->getStore()->getId();
        $ids = $this->helper->getBestSellerIds($storeId);
        if (empty($ids)) {
            return [];
        }
        $collection = $this->_productsFactory->create()
            ->addAttributeToSelect('*')
            ->addAttributeToFilter('entity_id', ['in' => $ids])
            ->addAttributeToFilter('status', ['in' => $this->productStatus->getVisibleStatusIds()])
            ->addStoreFilter($storeId)
            ->setVisibility($this->productVisibility->getVisibleInSiteIds());
        // Keep the report's ranking; $ids are integers.
        $collection->getSelect()->order(new \Magento\Framework\DB\Sql\Expression('FIELD(e.entity_id, ' . implode(',', $ids) . ')'));
        return $collection->setPageSize($pageSize)->setCurPage($page);
    }
    public function getRatingSummary($product)
    {
        $this->_reviewFactory->create()->getEntitySummary(
            $product,
            $this->_storeManager->getStore()->getId()
        );
        $ratingSummary = ($product->getRatingSummary()->getRatingSummary()) ?
            $product->getRatingSummary()->getRatingSummary() : 0 ;
        return $ratingSummary;
    }

    public function getImage($product, $imageId, $attributes = [])
    {
        return $this->_imageBuilder->setProduct($product)
            ->setImageId($imageId)
            ->setAttributes($attributes)
            ->create();
    }
    public function getTitle()
    {
        return $this->helper->getTitle();
    }


}