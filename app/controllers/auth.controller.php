
<?php
require_once __DIR__ . "/controller.controller.php";
require_once dirname(__DIR__) . "/models/user.model.php";

function login()
{
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = findUserByEmail($email);

        if (!empty($user) && password_verify($password, $user["password"])) {

            setSession('connexion',$user);

            header('Location: http://localhost:8000/note');
            return;
        }else{
            $error =  "Adresse email et/ou mot de passe incorrect";
        }



    }

    renderView('login', ['error'=>$error]);
}


function logout()
{
    unsetSession('connexion');

    header('Location: http://localhost:8000/login');
    exit;
}