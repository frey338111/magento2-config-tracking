<?php
declare(strict_types=1);

namespace Hmh\TrackConfigChange\Observer;

use Hmh\TrackConfigChange\Api\ConfigChangeLogRepositoryInterface;
use Hmh\TrackConfigChange\Model\Config\ConfigProvider;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog\CollectionFactory;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog\Collection;
use Hmh\TrackConfigChange\Util\ConfigChangeLogTrait;
use Magento\Backend\Model\Auth\Session as AuthSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\StoreManagerInterface;

class AdminSystemConfigSaveObserver implements ObserverInterface
{
    use ConfigChangeLogTrait;

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly ConfigProvider $configProvider,
        private readonly CollectionFactory $collectionFactory,
        private readonly ConfigChangeLogRepositoryInterface $logRepository,
        private readonly AuthSession $authSession,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function execute(Observer $observer): void
    {
        if (!$this->configProvider->isEnabled()) {
            return;
        }
        $configData = $observer->getEvent()->getData('configData');
        if ($configData instanceof DataObject) {
            $configData = $configData->getData();
        }
        if (!is_array($configData)) {
            return;
        }

        $section = $configData['section'] ?? '';
        $website = $configData['website'] ?? '';
        $store = $configData['store'] ?? '';
        [$scopeType, $scopeCode] = $this->resolveScope((string)$website, (string)$store);

        $groups = $configData['groups'] ?? [];
        if (!is_array($groups)) {
            return;
        }

        $userName = $this->resolveUserName();
        $this->collectConfigChanges(
            $groups,
            (string)$section,
            function (string $path, array $fieldData) use ($scopeType, $scopeCode, $userName): void {
                $this->processLog($path, $fieldData['value'], $scopeType, $scopeCode, $userName);
            }
        );
    }

    protected function processLog(
        string $path,
        mixed $newValue,
        string $scopeType,
        ?string $scopeCode,
        string $userName
    ): void {
        $collection = $this->getPendingLogCollection($path, $userName, $scopeType, $scopeCode);

        if (!$collection->getSize()) {
            return;
        }

        $currentValue = $this->scopeConfig->getValue($path, $scopeType, $scopeCode);

        $newValueString = $this->stringifyValue($newValue);

        foreach ($collection as $log) {
            if ($log->getOldValue() === $currentValue) {
                try {
                    $this->logRepository->delete($log);
                } catch (\Exception $exception) {
                    // ignore exception
                }
                continue;
            }

            $log->setNewValue($newValueString);
            $log->setStatus('complete');
            try {
                $this->logRepository->save($log);
            } catch (\Exception $exception) {
                // ignore exception
            }
        }
    }

    protected function stringifyValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_scalar($value)) {
            return (string)$value;
        }

        $encoded = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return $encoded === false ? null : $encoded;
    }

    protected function getPendingLogCollection(
        string $path,
        string $userName,
        string $scopeType,
        ?string $scopeCode
    ): Collection {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('config_path', $path);
        $collection->addFieldToFilter('status', 'pending');
        $collection->addFieldToFilter('user_name', $userName);
        [$websiteId, $storeId] = $this->resolveScopeIds($scopeType, $scopeCode);
        $collection->addFieldToFilter('website_id', $websiteId);
        $collection->addFieldToFilter('store_id', $storeId);
        $collection->setOrder('timestamp', 'DESC');
        $collection->setPageSize(1);

        return $collection;
    }
}
