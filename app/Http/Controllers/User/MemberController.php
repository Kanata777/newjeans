<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Member;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('user.members.index', compact('members'));
    }

    public function show($id)
    {
        $member = Member::findOrFail($id);
        return view('user.members.show', compact('member'));
    }
}