<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Api\Data;

use Magento\Framework\Api\ExtensibleDataInterface;

interface ConfigChangeLogInterface extends ExtensibleDataInterface
{
    public const ID = 'id';
    public const USER_NAME = 'user_name';
    public const CONFIG_PATH = 'config_path';
    public const CONFIG_LABEL = 'config_label';
    public const WEBSITE_ID = 'website_id';
    public const STORE_ID = 'store_id';
    public const OLD_VALUE = 'old_value';
    public const NEW_VALUE = 'new_value';
    public const STATUS = 'status';
    public const TIMESTAMP = 'timestamp';

    /**
     * Get log ID.
     *
     * @return int|null
     */
    public function getId(): ?int;

    /**
     * Set log ID.
     *
     * @param mixed $id
     * @return $this
     */
    public function setId($id): self;

    /**
     * Get user name.
     *
     * @return string|null
     */
    public function getUserName(): ?string;

    /**
     * Set user name.
     *
     * @param string $userName
     * @return $this
     */
    public function setUserName(string $userName): self;

    /**
     * Get config path.
     *
     * @return string|null
     */
    public function getConfigPath(): ?string;

    /**
     * Set config path.
     *
     * @param string $configPath
     * @return $this
     */
    public function setConfigPath(string $configPath): self;

    /**
     * Get config label.
     *
     * @return string|null
     */
    public function getConfigLabel(): ?string;

    /**
     * Set config label.
     *
     * @param string $configLabel
     * @return $this
     */
    public function setConfigLabel(string $configLabel): self;

    /**
     * Get website ID.
     *
     * @return int|null
     */
    public function getWebsiteId(): ?int;

    /**
     * Set website ID.
     *
     * @param int $websiteId
     * @return $this
     */
    public function setWebsiteId(int $websiteId): self;

    /**
     * Get store ID.
     *
     * @return int|null
     */
    public function getStoreId(): ?int;

    /**
     * Set store ID.
     *
     * @param int $storeId
     * @return $this
     */
    public function setStoreId(int $storeId): self;

    /**
     * Get old value.
     *
     * @return string|null
     */
    public function getOldValue(): ?string;

    /**
     * Set old value.
     *
     * @param string|null $oldValue
     * @return $this
     */
    public function setOldValue(?string $oldValue): self;

    /**
     * Get new value.
     *
     * @return string|null
     */
    public function getNewValue(): ?string;

    /**
     * Set new value.
     *
     * @param string|null $newValue
     * @return $this
     */
    public function setNewValue(?string $newValue): self;

    /**
     * Get status.
     *
     * @return string|null
     */
    public function getStatus(): ?string;

    /**
     * Set status.
     *
     * @param string|null $status
     * @return $this
     */
    public function setStatus(?string $status): self;

    /**
     * Get timestamp.
     *
     * @return string|null
     */
    public function getTimestamp(): ?string;

    /**
     * Set timestamp.
     *
     * @param string|null $timestamp
     * @return $this
     */
    public function setTimestamp(?string $timestamp): self;
}
