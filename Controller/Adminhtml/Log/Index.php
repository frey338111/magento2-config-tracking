<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Controller\Adminhtml\Log;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'Hmh_TrackConfigChange::config_change_log';

    public function __construct(
        Action\Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Hmh_TrackConfigChange::config_change_log');
        $resultPage->getConfig()->getTitle()->prepend(__('Config Change Tracking'));

        return $resultPage;
    }
}
