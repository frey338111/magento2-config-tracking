<?php
declare(strict_types=1);

namespace Hmh\TrackConfigChange\Plugin;

use Hmh\TrackConfigChange\Api\ConfigChangeLogRepositoryInterface;
use Hmh\TrackConfigChange\Model\ConfigChangeLogFactory;
use Hmh\TrackConfigChange\Model\Config\ConfigProvider;
use Hmh\TrackConfigChange\Util\ConfigChangeLogTrait;
use Hmh\TrackConfigChange\Model\Resolver\ConfigLabelResolver;
use Magento\Backend\Model\Auth\Session as AuthSession;
use Magento\Config\Controller\Adminhtml\System\Config\Save;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;

class SystemConfigSavePlugin
{
    use ConfigChangeLogTrait;

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly ConfigChangeLogRepositoryInterface $logRepository,
        private readonly ConfigChangeLogFactory $logFactory,
        private readonly AuthSession $authSession,
        private readonly StoreManagerInterface $storeManager,
        private readonly ConfigLabelResolver $configLabelResolver,
        private readonly ConfigProvider $configProvider
    ) {
    }

    public function afterGetConfigData(Save $subject, array $result): array
    {
        if (!$this->configProvider->isEnabled()) {
            return $result;
        }
        try {
            $section = $result ? (string)$result['section'] : '';
            $website = $result ? (string)$result['website'] : '';
            $store = $result ? (string)$result['store'] : '';
            [$scopeType, $scopeCode] = $this->resolveScope($website, $store);
            $this->collectConfigChanges(
                $result['groups'] ?? [],
                $section,
                function (string $path, array $fieldData) use ($scopeType, $scopeCode): void {
                    $this->processLog($path, $scopeType, $scopeCode);
                }
            );
        } catch (\Exception $exception) {
            //ignore exception
        }

        return $result;
    }

    protected function processLog(
        string $path,
        string $scopeType,
        ?string $scopeCode
    ): void {
        $currentValue = $this->scopeConfig->getValue($path, $scopeType, $scopeCode);
        [$websiteId, $storeId] = $this->resolveScopeIds($scopeType, $scopeCode);
        $log = $this->logFactory->create();
        $log->setUserName($this->resolveUserName());
        $log->setConfigPath($path);
        $log->setConfigLabel($this->configLabelResolver->getLabels($path));
        $log->setWebsiteId($websiteId);
        $log->setStoreId($storeId);
        $log->setOldValue($currentValue);
        try {
            $this->logRepository->save($log);
        } catch (\Exception $exception) {
            //ignore exception
        }
    }
}
