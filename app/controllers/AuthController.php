<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirectByRole($_SESSION['user']['role']);
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['mot_de_passe'] ?? '';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
            if ($password === '') $errors[] = 'Le mot de passe est obligatoire.';
            if (!$errors) {
                $user = (new Utilisateur())->findByEmail($email);
                if (!$user || !password_verify($password, $user['mot_de_passe'])) {
                    $errors[] = 'E-mail ou mot de passe incorrect.';
                } elseif ($user['statut_compte'] === 'SUSPENDU') {
                    $errors[] = 'Votre compte est suspendu.';
                } elseif ($user['statut_compte'] === 'EN_ATTENTE') {
                    $errors[] = 'Votre compte est en attente de validation par l’administrateur.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id' => (int) $user['id_utilisateur'],
                        'nom' => $user['nom'],
                        'prenom' => $user['prenom'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'id_tarif' => $user['id_tarif'],
                        'pays' => $user['pays'] ?? null,
                        'devise' => $user['devise_affichage'] ?? null,
                    ];
                    $this->redirectByRole($user['role']);
                }
            }
        }
        $this->view('auth/login', ['title' => 'Connexion', 'errors' => $errors]);
    }

    public function registerClient(): void
    {
        $errors = [];
        $tarifs = (new TarifDestination())->getActive();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitize($_POST);
            $errors = $this->validate($data, true);
            $model = new Utilisateur();
            if ($model->emailExists($data['email'])) $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            if (!$errors) {
                $model->createClient($data);
                $_SESSION['success'] = 'Compte client créé. Vous pouvez maintenant vous connecter.';
                $this->redirect('/Bridge/public/index.php?controller=auth&action=login');
            }
        }
        $this->view('auth/register-client', ['title' => 'Inscription client', 'errors' => $errors, 'tarifs' => $tarifs]);
    }

    public function registerProxy(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitize($_POST);
            $errors = $this->validate($data, false);
            $model = new Utilisateur();
            if ($model->emailExists($data['email'])) $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            if (!$errors) {
                $model->createProxy($data);
                $_SESSION['success'] = 'Compte proxy créé. Il doit être validé par un administrateur.';
                $this->redirect('/Bridge/public/index.php?controller=auth&action=login');
            }
        }
        $this->view('auth/register-proxy', ['title' => 'Inscription proxy', 'errors' => $errors]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('/Bridge/public/');
    }

    private function sanitize(array $input): array
    {
        return [
            'nom' => trim($input['nom'] ?? ''),
            'prenom' => trim($input['prenom'] ?? ''),
            'email' => strtolower(trim($input['email'] ?? '')),
            'telephone' => trim($input['telephone'] ?? ''),
            'mot_de_passe' => $input['mot_de_passe'] ?? '',
            'confirmation' => $input['confirmation'] ?? '',
            'id_tarif' => isset($input['id_tarif']) ? (int) $input['id_tarif'] : 0,
        ];
    }

    private function validate(array $data, bool $client): array
    {
        $errors = [];
        if ($data['nom'] === '' || $data['prenom'] === '') $errors[] = 'Le nom et le prénom sont obligatoires.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
        if (strlen($data['mot_de_passe']) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        if ($data['mot_de_passe'] !== $data['confirmation']) $errors[] = 'Les mots de passe ne correspondent pas.';
        if ($client && $data['id_tarif'] <= 0) $errors[] = 'Veuillez sélectionner votre pays.';
        return $errors;
    }

    private function redirectByRole(string $role): never
    {
        $routes = [
            'CLIENT' => '/Bridge/public/index.php?controller=client&action=index',
            'PROXY' => '/Bridge/public/index.php?controller=proxy&action=index',
            'ADMIN' => '/Bridge/public/index.php?controller=admin&action=index',
        ];
        $this->redirect($routes[$role] ?? '/Bridge/public/');
    }
}
