<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model;

use Hmh\TrackConfigChange\Api\ConfigChangeLogRepositoryInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogSearchResultsInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogSearchResultsInterfaceFactory;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog as ConfigChangeLogResource;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class ConfigChangeLogRepository implements ConfigChangeLogRepositoryInterface
{
    private ConfigChangeLogResource $resource;
    private ConfigChangeLogFactory $logFactory;
    private CollectionFactory $collectionFactory;
    private ConfigChangeLogSearchResultsInterfaceFactory $searchResultsFactory;
    private CollectionProcessorInterface $collectionProcessor;

    public function __construct(
        ConfigChangeLogResource $resource,
        ConfigChangeLogFactory $logFactory,
        CollectionFactory $collectionFactory,
        ConfigChangeLogSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->logFactory = $logFactory;
        $this->collectionFactory = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    public function save(ConfigChangeLogInterface $log): ConfigChangeLogInterface
    {
        try {
            $this->resource->save($log);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save config change log: %1', $exception->getMessage()),
                $exception
            );
        }

        return $log;
    }

    public function getById(int $id): ConfigChangeLogInterface
    {
        $log = $this->logFactory->create();
        $this->resource->load($log, $id);

        if (!$log->getId()) {
            throw new NoSuchEntityException(__('Config change log with ID "%1" does not exist.', $id));
        }

        return $log;
    }

    public function getList(SearchCriteriaInterface $searchCriteria): ConfigChangeLogSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    public function delete(ConfigChangeLogInterface $log): bool
    {
        try {
            $this->resource->delete($log);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete config change log: %1', $exception->getMessage()),
                $exception
            );
        }

        return true;
    }

    public function deleteById(int $id): bool
    {
        return $this->delete($this->getById($id));
    }
}
