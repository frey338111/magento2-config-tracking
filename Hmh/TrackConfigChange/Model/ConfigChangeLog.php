<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model;

use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogExtensionInterface;
use Hmh\TrackConfigChange\Api\Data\ConfigChangeLogInterface;
use Hmh\TrackConfigChange\Model\ResourceModel\ConfigChangeLog as ConfigChangeLogResource;
use Magento\Framework\Model\AbstractExtensibleModel;

class ConfigChangeLog extends AbstractExtensibleModel implements ConfigChangeLogInterface
{
    protected function _construct(): void
    {
        $this->_init(ConfigChangeLogResource::class);
    }

    public function getId(): ?int
    {
        $value = $this->getData(self::ID);
        return $value === null ? null : (int)$value;
    }

    public function setId($id): ConfigChangeLogInterface
    {
        return $this->setData(self::ID, $id);
    }

    public function getUserName(): ?string
    {
        return $this->getData(self::USER_NAME);
    }

    public function setUserName(string $userName): ConfigChangeLogInterface
    {
        return $this->setData(self::USER_NAME, $userName);
    }

    public function getConfigPath(): ?string
    {
        return $this->getData(self::CONFIG_PATH);
    }

    public function setConfigPath(string $configPath): ConfigChangeLogInterface
    {
        return $this->setData(self::CONFIG_PATH, $configPath);
    }

    public function getConfigLabel(): ?string
    {
        return $this->getData(self::CONFIG_LABEL);
    }

    public function setConfigLabel(string $configLabel): ConfigChangeLogInterface
    {
        return $this->setData(self::CONFIG_LABEL, $configLabel);
    }

    public function getWebsiteId(): ?int
    {
        $value = $this->getData(self::WEBSITE_ID);
        return $value === null ? null : (int)$value;
    }

    public function setWebsiteId(int $websiteId): ConfigChangeLogInterface
    {
        return $this->setData(self::WEBSITE_ID, $websiteId);
    }

    public function getStoreId(): ?int
    {
        $value = $this->getData(self::STORE_ID);
        return $value === null ? null : (int)$value;
    }

    public function setStoreId(int $storeId): ConfigChangeLogInterface
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    public function getOldValue(): ?string
    {
        return $this->getData(self::OLD_VALUE);
    }

    public function setOldValue(?string $oldValue): ConfigChangeLogInterface
    {
        return $this->setData(self::OLD_VALUE, $oldValue);
    }

    public function getNewValue(): ?string
    {
        return $this->getData(self::NEW_VALUE);
    }

    public function setNewValue(?string $newValue): ConfigChangeLogInterface
    {
        return $this->setData(self::NEW_VALUE, $newValue);
    }

    public function getStatus(): ?string
    {
        return $this->getData(self::STATUS);
    }

    public function setStatus(?string $status): ConfigChangeLogInterface
    {
        return $this->setData(self::STATUS, $status);
    }

    public function getTimestamp(): ?string
    {
        return $this->getData(self::TIMESTAMP);
    }

    public function setTimestamp(?string $timestamp): ConfigChangeLogInterface
    {
        return $this->setData(self::TIMESTAMP, $timestamp);
    }

    public function getExtensionAttributes(): ?ConfigChangeLogExtensionInterface
    {
        return $this->_getExtensionAttributes();
    }

    public function setExtensionAttributes(ConfigChangeLogExtensionInterface $extensionAttributes): ConfigChangeLogInterface
    {
        return $this->_setExtensionAttributes($extensionAttributes);
    }
}
