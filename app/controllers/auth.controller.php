
<?php
require_once __DIR__ . "/controller.controller.php";
require_once dirname(__DIR__) . "/models/auth.model.php";
require_once dirname(__DIR__) . "/core/sessionManager.php";

function login()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {

            renderView('login.html.php', [
                'error' => 'Veuillez remplir tous les champs.'
            ]);

            return;
        }

        $user = findUserByEmail($email);
        // var_dump($user);die;

        if (!$user) {

            renderView('login.html.php', [
                'error' => 'Email ou mot de passe incorrect.'
            ]);

            return;
        }

        if ($password !== $user['password']) {

            renderView('login.html.php', [
                'error' => 'Email ou mot de passe incorrect.'
            ]);

            return;
        }

        session_regenerate_id(true);

        setSession('connexion', $user);

        header('Location: http://localhost:8000');
        exit;
    }

    renderView('login.html.php', []);
}


function logout()
{
    destroySession();

    header('Location: http://localhost:8000/login');
    exit;
}