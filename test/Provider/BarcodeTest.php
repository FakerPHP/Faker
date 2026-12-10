<?php

declare(strict_types=1);

namespace Faker\Test\Provider;

use Faker\Calculator\Ean;
use Faker\Calculator\Isbn;
use Faker\Provider\Barcode;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class BarcodeTest extends TestCase
{
    public function testEan8(): void
    {
        $code = $this->faker->ean8();
        self::assertMatchesRegularExpression('/^\d{8}$/i', $code);
        self::assertTrue(Ean::isValid($code));
    }

    public function testEan13(): void
    {
        $code = $this->faker->ean13();
        self::assertMatchesRegularExpression('/^\d{13}$/i', $code);
        self::assertTrue(Ean::isValid($code));
    }

    public function testIsbn10(): void
    {
        $code = $this->faker->isbn10();
        self::assertMatchesRegularExpression('/^\d{9}[0-9X]$/i', $code);
        self::assertTrue(Isbn::isValid($code));
    }

    public function testIsbn13(): void
    {
        $code = $this->faker->isbn13();
        self::assertMatchesRegularExpression('/^\d{13}$/i', $code);
        self::assertTrue(Ean::isValid($code));
    }

    public function testIsbn13DoesNotGenerateIsmnPrefix(): void
    {
        for ($i = 0; $i < 100; ++$i) {
            $code = $this->faker->isbn13();
            self::assertMatchesRegularExpression('/^\d{13}$/i', $code);
            self::assertTrue(Ean::isValid($code));
            // 9790 is the ISMN (sheet music) prefix, not a valid ISBN-13.
            self::assertStringStartsNotWith('9790', $code);
        }
    }

    protected function getProviders(): iterable
    {
        yield new Barcode($this->faker);
    }
}
