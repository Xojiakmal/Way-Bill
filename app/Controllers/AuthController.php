<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

class AuthController
{
    public function form(Request $request): void
    {
        $next = Response::internalPath($request->get('next'));
        if (!Auth::enabled() || Auth::check($request)) {
            Response::redirect($next);
        }
        View::render('login', ['next' => $next], '');
    }

    public function login(Request $request): void
    {
        $next = Response::internalPath($request->post('next'));
        $error = Auth::enabled() ? Auth::attempt($request, (string)$request->post('password', '')) : null;
        if ($error !== null) {
            http_response_code(422);
            View::render('login', ['next' => $next, 'error' => $error], '');
            return;
        }
        Response::redirect($next);
    }

    public function logout(Request $request): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        Response::redirect('/login');
    }
}
