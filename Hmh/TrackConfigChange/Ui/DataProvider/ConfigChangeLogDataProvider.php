<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Ui\DataProvider;

use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog\CollectionFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class ConfigChangeLogDataProvider extends AbstractDataProvider
{
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->collection->addFieldToFilter('status', 'complete');
        $this->collection->setOrder('main_table.timestamp', 'DESC');

        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData(): array
    {
        $data = parent::getData();
        if (!isset($data['items']) || !is_array($data['items'])) {
            return $data;
        }

        foreach ($data['items'] as &$item) {
            $item['website_name'] = $this->resolveWebsiteName($item['website_id'] ?? null);
        }

        return $data;
    }

    private function resolveWebsiteName(mixed $websiteId): string
    {
        if ($websiteId === null || $websiteId === '' || (int)$websiteId === 0) {
            return (string)__('All Websites');
        }

        try {
            return $this->storeManager->getWebsite((int)$websiteId)->getName();
        } catch (NoSuchEntityException $exception) {
            return (string)$websiteId;
        }
    }
}
