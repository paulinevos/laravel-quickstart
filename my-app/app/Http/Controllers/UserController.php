<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function show(): View
    {
        DB::connection('mongodb')->enableQueryLog();

        return view('browse_users', [
            'users' => User::all(),
        ]);
    }
}
