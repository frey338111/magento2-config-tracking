<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model\Source;

use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog\CollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

class AdminUserOptions implements OptionSourceInterface
{
    public function __construct(
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    public function toOptionArray(): array
    {
        $collection = $this->collectionFactory->create();
        $connection = $collection->getConnection();
        $select = $connection->select()
            ->from($collection->getMainTable(), ['user_name'])
            ->distinct(true)
            ->where('user_name IS NOT NULL')
            ->where('user_name <> ?', '')
            ->order('user_name ASC');

        $userNames = $connection->fetchCol($select);
        $options = [];

        foreach ($userNames as $userName) {
            $options[] = [
                'value' => $userName,
                'label' => $userName,
            ];
        }

        return $options;
    }
}
