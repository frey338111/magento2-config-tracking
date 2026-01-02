<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Util;

use Magento\Backend\Model\Auth\Session as AuthSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

trait ConfigChangeLogTrait
{
    protected function resolveUserName(): string
    {
        if (!property_exists($this, 'authSession')) {
            return 'unknown';
        }

        $authSession = $this->authSession;
        if (!$authSession instanceof AuthSession) {
            return 'unknown';
        }

        return $authSession->getUser()?->getUserName() ?? 'unknown';
    }

    protected function collectConfigChanges(
        array $groups,
        string $pathPrefix,
        callable $fieldCallback
    ): void {
        foreach ($groups as $groupCode => $groupData) {
            if (!is_array($groupData)) {
                continue;
            }
            $groupPath = $pathPrefix === '' ? (string)$groupCode : $pathPrefix . '/' . $groupCode;
            if (isset($groupData['fields']) && is_array($groupData['fields'])) {
                $this->collectGroupFields($groupData['fields'], $groupPath, $fieldCallback);
            }
            if (isset($groupData['groups']) && is_array($groupData['groups'])) {
                $this->collectConfigChanges($groupData['groups'], $groupPath, $fieldCallback);
            }
        }
    }

    protected function collectGroupFields(
        array $fields,
        string $groupPath,
        callable $fieldCallback
    ): void {
        foreach ($fields as $fieldCode => $fieldData) {
            if (!is_array($fieldData) || !array_key_exists('value', $fieldData)) {
                continue;
            }
            if (!empty($fieldData['inherit'])) {
                continue;
            }
            $path = $groupPath . '/' . $fieldCode;
            $fieldCallback($path, $fieldData);
        }
    }

    protected function resolveScopeId(string $scopeType, ?string $scopeCode): int
    {
        [$websiteId, $storeId] = $this->resolveScopeIds($scopeType, $scopeCode);

        if ($scopeType === ScopeInterface::SCOPE_STORE) {
            return $storeId;
        }

        if ($scopeType === ScopeInterface::SCOPE_WEBSITE) {
            return $websiteId;
        }

        return 0;
    }

    protected function resolveScope(string $website, string $store): array
    {
        if ($store !== '') {
            return [ScopeInterface::SCOPE_STORE, $store];
        }

        if ($website !== '') {
            return [ScopeInterface::SCOPE_WEBSITE, $website];
        }

        return [ScopeConfigInterface::SCOPE_TYPE_DEFAULT, null];
    }

    protected function resolveScopeIds(string $scopeType, ?string $scopeCode): array
    {
        $websiteId = 0;
        $storeId = 0;

        try {
            if ($scopeType === ScopeInterface::SCOPE_WEBSITE && $scopeCode !== null) {
                $websiteId = (int)$this->storeManager->getWebsite($scopeCode)->getId();
            } elseif ($scopeType === ScopeInterface::SCOPE_STORE && $scopeCode !== null) {
                $store = $this->storeManager->getStore($scopeCode);
                $storeId = (int)$store->getId();
                $websiteId = (int)$store->getWebsiteId();
            }
        } catch (\Exception $exception) {
            // ignore exception
        }

        return [$websiteId, $storeId];
    }
}
