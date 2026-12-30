<?php

declare(strict_types=1);

namespace Faker\Test\Provider\ar_EG;

use Faker\Provider\ar_EG\Person;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class PersonTest extends TestCase
{
    public function testNationalIdNumber(): void
    {
        $nationalIdNumber = $this->faker->nationalIdNumber();
        self::assertMatchesRegularExpression('/^\d{14}$/', $nationalIdNumber);
    }

    public function testNationalIdNumberIsStructurallyValid(): void
    {
        // Governorate codes of the 27 Egyptian governorates.
        $governorateIds = [
            '01', '02', '03', '04', '11', '12', '13', '14', '15', '16', '17',
            '18', '19', '21', '22', '23', '24', '25', '26', '27', '28', '29',
            '31', '32', '33', '34', '35',
        ];

        for ($i = 0; $i < 100; ++$i) {
            $nationalIdNumber = $this->faker->nationalIdNumber();

            self::assertMatchesRegularExpression('/^\d{14}$/', $nationalIdNumber);
            self::assertContains(substr($nationalIdNumber, 7, 2), $governorateIds);
            self::assertNotSame('0000', substr($nationalIdNumber, 9, 4));

            $century = (int) $nationalIdNumber[0];
            self::assertContains($century, [2, 3]);

            $year = ($century + 17) * 100 + (int) substr($nationalIdNumber, 1, 2);
            $month = (int) substr($nationalIdNumber, 3, 2);
            $day = (int) substr($nationalIdNumber, 5, 2);
            self::assertTrue(checkdate($month, $day, $year), $nationalIdNumber);
            self::assertLessThanOrEqual(
                (int) date('Ymd'),
                $year * 10000 + $month * 100 + $day,
                $nationalIdNumber,
            );
        }
    }

    public function testNationalIdNumberGenderDigit(): void
    {
        for ($i = 0; $i < 100; ++$i) {
            $maleId = $this->faker->nationalIdNumber(Person::GENDER_MALE);
            // Digit 13 is odd for males.
            self::assertSame(1, (int) $maleId[12] % 2, $maleId);

            $femaleId = $this->faker->nationalIdNumber(Person::GENDER_FEMALE);
            // Digit 13 is even for females, and the sequence is never 0000.
            self::assertSame(0, (int) $femaleId[12] % 2, $femaleId);
            self::assertNotSame('0000', substr($femaleId, 9, 4), $femaleId);
        }
    }

    protected function getProviders(): iterable
    {
        yield new Person($this->faker);
    }
}
