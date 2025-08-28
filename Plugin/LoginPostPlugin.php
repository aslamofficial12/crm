<?php
namespace Hikmadh\LoginPage\Plugin;

use Magento\Customer\Controller\Account\LoginPost;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Customer\Model\Session;
use Magento\Customer\Api\GroupRepositoryInterface;

class LoginPostPlugin
{
    /**
     * @var Session
     */
    protected $customerSession;
    
    /**
     * @var GroupRepositoryInterface
     */
    protected $groupRepository;

    /**
     * Inject customer session
     */
    public function __construct(
    Session $customerSession,
    GroupRepositoryInterface $groupRepository
    )
    {
        $this->customerSession = $customerSession;
        $this->groupRepository = $groupRepository;
    }

    /**
     * After plugin for login redirect
     *
     * @param LoginPost $subject
     * @param Redirect $result
     * @return Redirect
     */
    public function afterExecute(LoginPost $subject, $result)
    {
     $customer = $this->customerSession->getCustomer();
     $groupId = $customer->getGroupId();
     $group = $this->groupRepository->getById($groupId);
     $groupName = $group->getCode();
        if ($this->customerSession->isLoggedIn()) {
 
                 if ($groupName === 'crmadmin') {
        $result->setPath('crmlead/index/index');
    } else {
        $result->setPath('crm/index/index');
    }
        }

        return $result;
    }
}

