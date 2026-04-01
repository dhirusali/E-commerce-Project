<?php
namespace Claude\SortByRating\Model\Elasticsearch\Adapter\FieldMapper;

use Magento\Elasticsearch\Model\Adapter\FieldMapper\Product\FieldProvider\FieldType\ConverterInterface;
use Magento\Elasticsearch\Model\Adapter\FieldMapper\Product\FieldProviderInterface;


class RatingField implements FieldProviderInterface
{
    private $fieldTypeConverter;

    public function __construct(
        ConverterInterface $fieldTypeConverter
    ) {
        $this->fieldTypeConverter = $fieldTypeConverter;
    }

    public function getFields(array $context = []): array
    {
        return [
            'rating' => [
                'type' => $this->fieldTypeConverter->convert(ConverterInterface::INTERNAL_DATA_TYPE_INT)
            ]
        ];
    }
}

?>