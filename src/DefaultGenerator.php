<?php

namespace Faker;

/**
 * This generator returns a default value for all called properties
 * and methods.
 *
 * @mixin Generator
 *
 * @deprecated Use ChanceGenerator instead
 */
class DefaultGenerator
{
    protected $default;

    public function __construct($default = null)
    {
        trigger_deprecation('fakerphp/faker', '1.16', 'Class "%s" is deprecated, use "%s" instead.', __CLASS__, ChanceGenerator::class);

        $this->default = $default;
    }

    public function ext(): self
    {
        return $this;
    }

    /**
     * @deprecated Use a method instead.
     */
    public function __get(string $attribute)
    {
        trigger_deprecation('fakerphp/faker', '1.14', 'Accessing property "%s" is deprecated, use "%s()" instead.', $attribute, $attribute);

        return $this->default;
    }

    public function __call(string $method, array $attributes)
    {
        return $this->default;
    }
}
