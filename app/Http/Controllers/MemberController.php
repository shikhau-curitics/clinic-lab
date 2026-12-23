<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;

class MemberController extends Controller
{
    // Laravel sees the type hint "Member $member" and the route segment {member},
    // runs: select * from members where id = ? ... and passes the model in.
    // If no row is found, it returns 404 before this method runs.
    public function show(Member $member): JsonResponse
    {
        return response()->json([
            'id' => $member->id,
            'name' => $member->first_name.' '.$member->last_name,
        ]);
    }
}
