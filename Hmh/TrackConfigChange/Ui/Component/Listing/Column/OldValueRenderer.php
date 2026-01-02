<?php
declare(strict_types=1);

namespace Hmh\TrackConfigChange\Ui\Component\Listing\Column;

use Magento\Framework\Escaper;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class OldValueRenderer extends Column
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
     * Prepare data source for old value rendering.
     *
     * @inheritdoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            $oldValue = $this->normalizeToString($item['old_value'] ?? '');
            $newValue = $this->normalizeToString($item['new_value'] ?? '');

            $item['old_value'] = $this->formatValue($oldValue, $newValue);
        }
        unset($item);

        return $dataSource;
    }

    protected function formatValue(string $oldValue, string $newValue): string
    {
        if ($oldValue === '') {
            return '<div style="white-space:normal; word-break:break-word;">Add: '
                . '<span style="color:#1a7f37;">' . $this->escaper->escapeHtml($newValue) . '</span>'
                . '</div>';
        }

        return '<div style="white-space:normal; word-break:break-word;">'
            . '<span style="color:#b42318;">' . $this->escaper->escapeHtml($oldValue) . '</span>'
            . '<br/><strong>----&gt;</strong><br/>'
            . '<span style="color:#1a7f37;">' . $this->escaper->escapeHtml($newValue) . '</span>'
            . '</div>';
    }

    protected function normalizeToString(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        if (is_scalar($value)) {
            return (string)$value;
        }

        $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return $json === false ? '' : $json;
    }
}
