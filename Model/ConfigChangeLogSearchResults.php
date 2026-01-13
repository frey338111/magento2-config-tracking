<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model;

use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogSearchResultsInterface;
use Magento\Framework\Api\SearchResults;

class ConfigChangeLogSearchResults extends SearchResults implements ConfigChangeLogSearchResultsInterface
{
}
