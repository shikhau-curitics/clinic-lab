<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\MemberStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pure enum logic needs no database or app, so it extends PHPUnit's TestCase directly,
 * like CM's tests/Unit/Enums tests. Feature tests extend Tests\TestCase.
 */
class MemberStatusTest extends TestCase
{
    /**
     * @return array<string, array{MemberStatus, string}>
     */
    public static function labels(): array
    {
        return [
            'active' => [MemberStatus::Active, 'Active'],
            'inactive' => [MemberStatus::Inactive, 'Inactive'],
            'deceased' => [MemberStatus::Deceased, 'Deceased'],
        ];
    }

    #[DataProvider('labels')]
    public function test_every_case_has_a_human_label(MemberStatus $status, string $label): void
    {
        $this->assertSame($label, $status->label());
    }

    public function test_it_builds_from_the_stored_value(): void
    {
        $this->assertSame(MemberStatus::Deceased, MemberStatus::from('deceased'));
    }

    public function test_an_unknown_value_returns_null_instead_of_throwing(): void
    {
        $this->assertNull(MemberStatus::tryFrom('ACTIVE'));
    }

    public function test_only_active_members_can_be_contacted(): void
    {
        $this->assertTrue(MemberStatus::Active->isContactable());
        $this->assertFalse(MemberStatus::Inactive->isContactable());
        $this->assertFalse(MemberStatus::Deceased->isContactable());
    }
}
