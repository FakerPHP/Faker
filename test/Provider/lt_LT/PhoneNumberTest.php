<?php

declare(strict_types=1);

namespace Faker\Test\Provider\lt_LT;

use Faker\Provider\lt_LT\PhoneNumber;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class PhoneNumberTest extends TestCase
{
    public function testPhoneNumberFormat(): void
    {
        for ($i = 0; $i < 100; ++$i) {
            $number = $this->faker->phoneNumber();
            self::assertMatchesRegularExpression('/^[0-9 ()+]+$/', $number);

            $digits = str_replace([' ', '(', ')'], '', $number);
            self::assertMatchesRegularExpression('/^(?:0|\+370)(?:6\d{7}|5\d{7}|46\d{6})$/', $digits);
        }
    }

    protected function getProviders(): iterable
    {
        yield new PhoneNumber($this->faker);
    }
}
