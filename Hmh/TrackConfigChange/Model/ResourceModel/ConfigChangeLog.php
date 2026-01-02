<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class ConfigChangeLog extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('hmh_config_change_log', 'id');
    }
}
