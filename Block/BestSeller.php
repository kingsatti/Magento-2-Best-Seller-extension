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

   public function __construct(
       \Magento\Backend\Block\Template\Context $context,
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
    public  function  getLimits()
    {
        return $limit = ($this->getRequest()->getParam('limit'))? $this->getRequest()->getParam('limit') : 5;
    }
    public function getBestSellerData(){

      $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;

      $pageSize=($this->getRequest()->getParam('limit'))? $this->getRequest()->getParam('limit') : 5;
       $collection = $this->_collectionFactory->create()
                    ->setModel('Magento\Catalog\Model\Product')


                   ;

      $bestSeller = $collection->getColumnValues('product_id');
        if (empty($bestSeller)) {
            return $bestSeller;
        }
      $newCollection = $this->_productsFactory->create()->addAttributeToSelect('*')->addFieldToFilter('entity_id',array('in',$bestSeller));
          $newCollection->addAttributeToFilter('status', ['in' => $this->productStatus->getVisibleStatusIds()]);
                $newCollection->setVisibility($this->productVisibility->getVisibleInSiteIds())->setPageSize($pageSize)->setCurPage($page);

       return $newCollection;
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