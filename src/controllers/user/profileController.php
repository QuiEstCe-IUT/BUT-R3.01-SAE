<?php

namespace src\controllers\user;

use src\models\UserModel;
use src\views\user\ProfileView;

class ProfileController
{
    public function execute(): void
    {
        if (!isset($_SESSION['suid'], $_SESSION['user_id'])) {
            header('Location: /user/login');
            exit;
        }

        $user = UserModel::getUserById((int) $_SESSION['user_id']);

        if ($user === false) {
            header('Location: /user/login');
            exit;
        }

        // Ne pas transmettre le hash du mot de passe à la vue.
        $profile = [
            'login' => $user['login'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'phone_number' => $user['phone_number'],
            'adress' => $user['adress'],
        ];

        (new ProfileView())->show($profile);
    }
}