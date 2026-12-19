<?php

namespace src\views\board;

use src\views\_Layout;

class PickView
{
    public function show($characters, bool $opponentPicking = false, bool $hasPicked = false)
    {
        $layout = new _Layout();
        $characters = $characters ?? [];
        ?>
        <!DOCTYPE html>
        <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <?php $layout->start_page(); ?>
                <title>Choisir un personnage</title>
            </head>
            <body>
                <header>
                    <?php $layout->navigation(); ?>
                </header>

                <main>
                    <h1>Choisissez votre personnage</h1>

                    <?php if ($opponentPicking): ?>
                        <output>
                            <p>Le joueur adverse est toujours en train de choisir son personnage...</p>
                        </output>
                    <?php endif; ?>

                    <?php if ($hasPicked): ?>
                        <p>Votre personnage est enregistré. En attente du début de la partie...</p>
                    <?php elseif (empty($characters)): ?>
                        <p>Aucun personnage disponible.</p>
                    <?php else: ?>
                        <form action="/board/selectCharacter" method="POST">
                            <div>
                                <?php foreach ($characters as $character): ?>
                                    <label>
                                        <input
                                            type="radio"
                                            name="character_id"
                                            value="<?= htmlspecialchars((string)$character['id']) ?>"
                                            required
                                        >
                                        <span><?= htmlspecialchars($character['name']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit">Valider</button>
                        </form>
                    <?php endif; ?>
                </main>

                <footer>
                    <?php $layout->end_page(); ?>
                </footer>
            </body>
        </html>
        <?php
    }
}
