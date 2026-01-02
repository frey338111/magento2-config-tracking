<?php

declare(strict_types=1);

namespace Hmh\TrackConfigChange\Model\Resolver;

use Magento\Config\Model\Config\Structure;
class ConfigLabelResolver
{
    public function __construct(
        private readonly Structure $configStructure
    ) {
    }
    public function getLabels(string $path): string
    {
        $parts = explode('/', $path);
        if (count($parts) < 3) {
            return $path;
        }

        [$sectionCode, $groupCode] = $parts;
        $section = $this->configStructure->getElement($sectionCode);
        $group = $this->configStructure->getElementByPathParts([$sectionCode, $groupCode]);
        $field = $this->configStructure->getElementByConfigPath($path);

        if (!$section || !$group || !$field) {
            return $path;
        }

        $sectionLabel = (string)$section->getLabel();
        $groupLabel = (string)$group->getLabel();
        $fieldLabel = (string)$field->getLabel();

        if ($sectionLabel === '' || $groupLabel === '' || $fieldLabel === '') {
            return $path;
        }

        return $sectionLabel . '-' . $groupLabel . '-' . $fieldLabel;
    }
}
