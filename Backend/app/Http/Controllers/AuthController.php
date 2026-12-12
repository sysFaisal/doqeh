<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // TODO: buat user baru & terbitkan token
    }

    public function login(LoginRequest $request)
    {
        // TODO: verifikasi kredensial & terbitkan token
    }
}
