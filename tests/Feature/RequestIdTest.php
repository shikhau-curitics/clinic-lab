<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\AssignRequestId;
use App\Models\Member;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

final class RequestIdTest extends TestCase
{
    use DatabaseTransactions; // each test runs in a transaction that is rolled back

    public function test_it_generates_a_request_id_when_none_is_sent(): void
    {
        $member = Member::create(['first_name' => 'Test', 'last_name' => 'Member']);

        $response = $this->get(route('members.show', $member));

        $response->assertOk();
        $response->assertHeader(AssignRequestId::HEADER);
        $this->assertTrue(Str::isUuid($response->headers->get(AssignRequestId::HEADER)));
    }

    public function test_it_echoes_the_callers_request_id(): void
    {
        $member = Member::create(['first_name' => 'Test', 'last_name' => 'Member']);

        $this->withHeader(AssignRequestId::HEADER, 'abc-123')
            ->get(route('members.show', $member))
            ->assertOk()
            ->assertHeader(AssignRequestId::HEADER, 'abc-123');
    }

    public function test_a_missing_member_still_gets_a_request_id(): void
    {
        // TODO (yours): GET /members/999999,
        // assert it is 404, and assert the X-Request-Id header is present.
        // $this->withHeader(AssignRequestId::HEADER, 'abc-123')
        //     ->get(route('members.show', 999999))
        //     ->assertNotFound()
        //     ->assertHeader(AssignRequestId::HEADER, 'abc-123');

        $this->get('/members/999999')                 // 1. send the request
            ->assertNotFound()                        // 2. status must be 404
            ->assertHeader(AssignRequestId::HEADER);  // 3. header must exist (any value)
    }
}
