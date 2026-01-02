<?php
declare(strict_types=1);

namespace Hmh\TrackConfigChange\Ui\Component\Listing\Column;

use Magento\Framework\Escaper;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class ConfigPathLabel extends Column
{
    private Escaper $escaper;
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        Escaper $escaper,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
        $this->escaper = $escaper;
    }

    /**
     * Prepare data source for config path labels.
     *
     * @inheritdoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            $path = $item['config_path'] ?? '';
            $label = $item['config_label'] ?? '';

            $pathHtml = $this->escaper->escapeHtml($path);
            $labelHtml = $this->escaper->escapeHtml($label);

            if ($labelHtml !== '') {
                $item['config_path'] = $pathHtml . '<br/>' . $labelHtml;
            } else {
                $item['config_path'] = $pathHtml;
            }
        }
        unset($item);

        return $dataSource;
    }
}
