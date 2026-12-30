<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $member = $request->user('member');

        return view('site.member.dashboard', [
            'member' => $member,
            'projects' => $member->projects,
        ]);
    }
}
