<?php
declare(strict_types=1);

namespace Hmh\TrackConfigChange\Api;

use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface ConfigChangeLogRepositoryInterface
{
    public function save(ConfigChangeLogInterface $log): ConfigChangeLogInterface;

    public function getById(int $id): ConfigChangeLogInterface;

    public function getList(SearchCriteriaInterface $searchCriteria): ConfigChangeLogSearchResultsInterface;

    public function delete(ConfigChangeLogInterface $log): bool;

    public function deleteById(int $id): bool;
}
