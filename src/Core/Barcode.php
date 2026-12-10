<?php

declare(strict_types=1);

namespace Faker\Core;

use Faker\Calculator;
use Faker\Extension;

/**
 * @experimental This class is experimental and does not fall under our BC promise
 */
final class Barcode implements Extension\BarcodeExtension
{
    private Extension\NumberExtension $numberExtension;

    public function __construct(Extension\NumberExtension $numberExtension)
    {
        $this->numberExtension = $numberExtension;
    }

    private function ean(int $length = 13): string
    {
        $code = Extension\Helper::numerify(str_repeat('#', $length - 1));

        return sprintf('%s%s', $code, Calculator\Ean::checksum($code));
    }

    public function ean13(): string
    {
        return $this->ean();
    }

    public function ean8(): string
    {
        return $this->ean(8);
    }

    public function isbn10(): string
    {
        $code = Extension\Helper::numerify(str_repeat('#', 9));

        return sprintf('%s%s', $code, Calculator\Isbn::checksum($code));
    }

    public function isbn13(): string
    {
        // The 978 group allows any following digits, but in the 979 group the
        // 9790 prefix is reserved for ISMN (sheet music) and is not a valid
        // ISBN-13, so the first digit after 979 must be 1-9.
        if ($this->numberExtension->numberBetween(8, 9) === 9) {
            $code = '979' . $this->numberExtension->numberBetween(1, 9) . Extension\Helper::numerify(str_repeat('#', 8));
        } else {
            $code = '978' . Extension\Helper::numerify(str_repeat('#', 9));
        }

        return sprintf('%s%s', $code, Calculator\Ean::checksum($code));
    }
}
