<?php
namespace Hikmadh\LoginPage\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\Response\RedirectInterface;
use Magento\Framework\App\ActionFlag;

class RedirectAfterLogout implements ObserverInterface
{
    protected $redirect;
    protected $actionFlag;

    public function __construct(
        RedirectInterface $redirect,
        ActionFlag $actionFlag
    ) {
        $this->redirect = $redirect;
        $this->actionFlag = $actionFlag;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $controller = $observer->getControllerAction();
        // after logout → go to login page
        $this->redirect->redirect($controller->getResponse(), 'customer/account/login');
        $this->actionFlag->set('', \Magento\Framework\App\ActionInterface::FLAG_NO_DISPATCH, true);
    }
}
