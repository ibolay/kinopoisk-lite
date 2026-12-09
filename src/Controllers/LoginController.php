<?php

namespace App\Controllers;

use App\Kernel\Controller\Controller;

class LoginController extends Controller
{
    public function index(): void
    {
        $this->view(name: 'login', title: 'Вход');    
    }

    public function login()
    {
        $email = $this->request()->input('email');
        $password = $this->request()->input('password');

        if ($this->auth()->attempt($email, $password)) {
            $this->redirect('/kinopoisk-lite');
        }

        $this->session()->set('error', 'Неверный логин или пароль');

        $this->redirect('/kinopoisk-lite/login');
    }

    public function logout(): void
    {
        $this->auth()->logout();
        session_write_close();

        $this->redirect('/kinopoisk-lite/login');
    }
}