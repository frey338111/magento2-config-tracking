<?php

namespace Hmh\TrackConfigChange\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogInterface;

interface ConfigChangeLogSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get config change log items.
     *
     * @return ConfigChangeLogInterface[]
     */
    public function getItems();

    /**
     * Set config change log items.
     *
     * @param ConfigChangeLogInterface[] $items
     */
    public function setItems(array $items);
}
