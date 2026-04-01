<?php

declare(strict_types=1);

namespace App\Core;

class BaseController
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);

        // Render view into $content
        ob_start();
        include VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        $content = ob_get_clean();

        // Wrap in layout
        include VIEWS_PATH . '/layouts/' . $layout . '.php';
    }

    protected function renderAdmin(string $view, array $data = []): void
    {
        $this->render($view, $data, 'admin');
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . APP_URL . $url);
        exit;
    }

    protected function redirectExternal(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            $this->redirect('/login');
        }
    }

    protected function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    protected function isAdmin(): bool
    {
        return $this->isLoggedIn() && !empty($_SESSION['is_admin']);
    }

    protected function currentUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return [
            'id'      => $_SESSION['user_id'],
            'name'    => $_SESSION['user_name'],
            'email'   => $_SESSION['user_email'],
            'picture' => $_SESSION['user_picture'],
            'is_admin'=> $_SESSION['is_admin'],
        ];
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die('CSRF verification failed.');
        }
    }

    protected function sanitize(string $input): string
    {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    protected function slug(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
