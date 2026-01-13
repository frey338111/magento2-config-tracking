<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog;

use Hmh\TrackConfigChange\Model\ConfigChangeLog as ConfigChangeLogModel;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog as ConfigChangeLogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(ConfigChangeLogModel::class, ConfigChangeLogResource::class);
    }
}
