<?php

declare(strict_types=1);

class AdminController extends Controller
{
    private Utilisateur $utilisateurModel;

    public function __construct()
    {
        $this->utilisateurModel = new Utilisateur();
    }

    public function index(): void
    {
        $this->requireRole('ADMIN');

        header('Location: /Bridge/public/index.php?controller=admin&action=proxies');
        exit;
    }

    public function proxies(): void
    {
        $this->requireRole('ADMIN');

        $proxies = $this->utilisateurModel->getAllProxies();

        $this->view('admin/proxies', [
            'title' => 'Gestion des proxies',
            'proxies' => $proxies
        ]);
    }

    public function activate(): void
    {
        $this->requireRole('ADMIN');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->utilisateurModel->activateProxy($id);
        }

        header('Location: /Bridge/public/index.php?controller=admin&action=proxies');
        exit;
    }

    public function suspend(): void
    {
        $this->requireRole('ADMIN');

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->utilisateurModel->suspendProxy($id);
        }

        header('Location: /Bridge/public/index.php?controller=admin&action=proxies');
        exit;
    }
}