<?php

namespace Level51\ColorPicker;

use SilverStripe\Core\Validation\ValidationResult;
use SilverStripe\Forms\FormField;
use SilverStripe\View\Requirements;

/**
 * FormField showing a basic HEX color picker.
 *
 * @package Level51\ColorPicker
 */
class ColorPickerField extends FormField
{
    private string $defaultValue = '';

    public function Field($properties = array())
    {
        Requirements::javascript('level51/silverstripe-color-picker: dist/silverstripe-color-picker.js');
        Requirements::css('level51/silverstripe-color-picker: dist/silverstripe-color-picker.css');

        return parent::Field($properties);
    }

    /**
     * Get the payload passed to the vue component.
     *
     * @return string
     */
    public function getPayload()
    {
        return json_encode(
            [
                'id'           => $this->ID(),
                'name'         => $this->getName(),
                'value'        => $this->getValue(),
                'defaultValue' => $this->defaultValue,
            ],
        );
    }


    public function validate(): ValidationResult
    {
        $result = parent::validate();

        $value = $this->getValue();
        if ($value && is_string($value) && strlen($value) !== 7) {
            $result->addFieldError(
                $this->getName(),
                _t(__CLASS__ . '.ERR_INVALID_HEX_VALUE'),
            );
        }

        return $result;
    }

    public function setDefaultValue(string $value)
    {
        $this->defaultValue = $value;

        return $this;
    }
}
