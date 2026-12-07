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

class BestSellerHome extends \Magento\Framework\View\Element\Template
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

        $this->_collectionFactory = $collectionFactory;
        $this->helper = $helper;
        $this->_coreRegistry = $registry;
        $this->_reviewFactory=$_reviewFactory;
        $this->_imageBuilder=$_imageBuilder;
        $this->productStatus = $productStatus;
        $this->productVisibility = $productVisibility;

        $this->_productsFactory = $productsFactory;
        parent::__construct($context, $data);
    }



    public function getBestSellerData(){

        $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;

        $pageSize=$this->helper->getNoProductShown();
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
        return $this->helper->getHomeTitle();
    }


}