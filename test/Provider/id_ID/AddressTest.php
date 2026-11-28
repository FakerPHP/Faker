<?php

declare(strict_types=1);

namespace Faker\Test\Provider\id_ID;

use Faker\Provider\id_ID\Address;
use Faker\Test\TestCase;

/**
 * @group legacy
 */
final class AddressTest extends TestCase
{
    public function testStatesAndAbbreviationsMatch(): void
    {
        $states = (new \ReflectionClass(Address::class))->getStaticPropertyValue('state');
        $stateAbbr = (new \ReflectionClass(Address::class))->getStaticPropertyValue('stateAbbr');

        // Indonesia has 38 provinces since Papua Barat Daya was formed in 2022
        self::assertCount(38, $states);
        self::assertCount(38, array_unique($states));
        self::assertCount(38, $stateAbbr);
        self::assertCount(38, array_unique($stateAbbr));
    }

    public function testStateIncludesNewPapuaProvinces(): void
    {
        $states = (new \ReflectionClass(Address::class))->getStaticPropertyValue('state');

        self::assertContains('Papua Selatan', $states);
        self::assertContains('Papua Tengah', $states);
        self::assertContains('Papua Pegunungan', $states);
        self::assertContains('Papua Barat Daya', $states);
    }

    public function testState(): void
    {
        $states = (new \ReflectionClass(Address::class))->getStaticPropertyValue('state');

        self::assertContains($this->faker->state(), $states);
    }

    public function testStateAbbr(): void
    {
        $stateAbbr = (new \ReflectionClass(Address::class))->getStaticPropertyValue('stateAbbr');

        self::assertContains($this->faker->stateAbbr(), $stateAbbr);
    }

    protected function getProviders(): iterable
    {
        yield new Address($this->faker);
    }
}
