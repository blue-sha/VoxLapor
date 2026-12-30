<?php

namespace Config;

use Myth\Auth\Config\Auth as BaseAuth;

class Auth extends BaseAuth
{
    public $requireActivation = 'Myth\Auth\Authentication\Activators\EmailActivator';
    public $activeResetter    = true;
    public $landingRoute = 'dashboard';
    public $validFields    = ['username'];
    public $personalFields = ['nama', 'email','full_name'];
    public $defaultUserGroup  = 'user';

    public $views = [
        'login'           => 'App\Views\Auth\login',
        'register'        => 'App\Views\Auth\register',
        'forgot'          => 'Myth\Auth\Views\forgot',
        'reset'           => 'Myth\Auth\Views\reset',
        'emailForgot'     => 'Myth\Auth\Views\emails\forgot',
        'emailActivation' => 'Myth\Auth\Views\emails\activation',
    ];

    public $userModel = \App\Models\UserModel::class;
}
