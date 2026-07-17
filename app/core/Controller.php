<?php

declare(strict_types=1);

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            exit('Vue introuvable.');
        }

        require __DIR__ . '/../views/layouts/header.php';
        require $viewFile;
        require __DIR__ . '/../views/layouts/footer.php';
    }



    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    protected function requireRole(string $role): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/Bridge/public/index.php?controller=auth&action=login');
        }
        if (($_SESSION['user']['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Accès refusé.');
        }
    }
}
