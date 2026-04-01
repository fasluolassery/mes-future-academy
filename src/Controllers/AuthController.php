<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth\GoogleAuth;
use App\Core\BaseController;
use App\Models\User;

class AuthController extends BaseController
{
    public function showLogin(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->render('auth/login', ['pageTitle' => 'Login']);
    }

    public function redirectToGoogle(): void
    {
        $auth = new GoogleAuth();
        $this->redirectExternal($auth->getAuthUrl());
    }

    public function handleCallback(): void
    {
        $code  = $_GET['code']  ?? '';
        $state = $_GET['state'] ?? '';
        $error = $_GET['error'] ?? '';

        if ($error || !$code) {
            $this->setFlash('error', 'Google login was cancelled or failed.');
            $this->redirect('/login');
        }

        $auth     = new GoogleAuth();
        $userInfo = $auth->handleCallback($code, $state);

        if (!$userInfo) {
            $this->setFlash('error', 'Failed to authenticate with Google. Please try again.');
            $this->redirect('/login');
        }

        $isAdmin = GoogleAuth::isAdminEmail($userInfo['email']);

        $user = User::upsert([
            'google_id' => $userInfo['google_id'],
            'email'     => $userInfo['email'],
            'name'      => $userInfo['name'],
            'picture'   => $userInfo['picture'],
            'is_admin'  => $isAdmin,
        ]);

        // Set session
        $_SESSION['user_id']      = $user['id'];
        $_SESSION['user_name']    = $user['name'];
        $_SESSION['user_email']   = $user['email'];
        $_SESSION['user_picture'] = $user['picture'];
        $_SESSION['is_admin']     = (bool) $user['is_admin'];

        if ($isAdmin) {
            $this->setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            $this->redirect('/admin');
        } else {
            $this->setFlash('info', 'You are logged in but do not have admin access.');
            $this->redirect('/');
        }
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/');
    }
}
