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
namespace QaisarSatti\BestSeller\Controller\Index;

class Index extends \Magento\Framework\App\Action\Action

{

	public function execute()
	{      
		$this->_view->loadLayout();
		$this->_view->renderLayout();
	}

}