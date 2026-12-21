<?php

namespace src\views\user;

use src\views\_Layout;

/**
 * View for the user profile page.
 */
class ProfileView
{
    /**
     * Display the current user's profile.
     *
     * @param array<string, mixed> $profile
     */
    public function show(array $profile): void
    {
        $layout = new _Layout();
        $login = htmlspecialchars((string) ($profile['login'] ?? ''), ENT_QUOTES, 'UTF-8');
        $firstName = htmlspecialchars((string) ($profile['first_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $lastName = htmlspecialchars((string) ($profile['last_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars((string) ($profile['email'] ?? ''), ENT_QUOTES, 'UTF-8');
        $phoneNumber = htmlspecialchars((string) ($profile['phone_number'] ?? ''), ENT_QUOTES, 'UTF-8');
        $address = htmlspecialchars((string) ($profile['adress'] ?? ''), ENT_QUOTES, 'UTF-8');
        ?>
        <!DOCTYPE html>
        <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <link rel="stylesheet" href="../assets/styles/_default.min.css">
                <link rel="stylesheet" href="../assets/styles/_navigation.min.css">
                <link rel="stylesheet" href="../assets/styles/loginStyle.min.css">
                <?php $layout->start_page(); ?>
            </head>
            <body>
                <div id="main-container">
                    <header>
                        <?php $layout->navigation(); ?>
                    </header>
                    <div id="right-container">
                        <main>
                            <section class="cont" style="width: 60%; padding: 20px;">
                                <h1>Mon profil</h1>
                                <dl>
                                    <dt>Pseudo</dt>
                                    <dd><?= $login ?></dd>

                                    <dt>Prénom</dt>
                                    <dd><?= $firstName !== '' ? $firstName : 'Non renseigné' ?></dd>

                                    <dt>Nom</dt>
                                    <dd><?= $lastName !== '' ? $lastName : 'Non renseigné' ?></dd>

                                    <dt>Adresse e-mail</dt>
                                    <dd><?= $email ?></dd>

                                    <dt>Téléphone</dt>
                                    <dd><?= $phoneNumber !== '' ? $phoneNumber : 'Non renseigné' ?></dd>

                                    <dt>Adresse</dt>
                                    <dd><?= $address !== '' ? $address : 'Non renseignée' ?></dd>
                                </dl>
                                <a href="/user/logout" class="link">Se déconnecter</a>
                            </section>
                        </main>
                        <footer>
                            <?php $layout->end_page(); ?>
                        </footer>
                    </div>
                </div>
            </body>
        </html>
        <?php
    }
}