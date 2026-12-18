<?php

namespace App\Controllers;

use Myth\Auth\Controllers\AuthController as MythAuthController;

class AuthController extends MythAuthController
{
    public function attemptLogin()
    {
        $response = parent::attemptLogin();

        if ($this->auth->check()) {
            unset($_SESSION['redirect_url']);
            session()->remove('redirect_url');

            return redirect()->to(site_url('dashboard'));
        }

        return $response;
    }

    public function logout()
    {
        unset($_SESSION['redirect_url']);
        session()->remove('redirect_url');

        if ($this->auth->check()) {
            $this->auth->logout();
        }

        return redirect()->to(site_url('login'));

    }
}