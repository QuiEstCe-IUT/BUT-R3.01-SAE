<?php

namespace src\views\board;

use src\views\_Layout;

/**
 * View for the lobby page.
 */
class LobbyView
{
    public function show($rooms, $currentRoom = null, bool $roomNotFound = false)
    {
        $layout = new _Layout();
        $rooms = $rooms ?? [];
        ?>
        <!DOCTYPE html>
        <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <?php $layout->start_page(); ?>
                <title>Qui est-ce ? - Salons</title>
            </head>
            <body>
                <main>
                    <h1>Salons de jeu</h1>

                    <?php if ($roomNotFound): ?>
                        <div role="alert">
                            <p>Le salon que vous avez essayé de rejoindre n'existe plus.</p>
                            <a href="/lobby">Retour à la liste des salons</a>
                        </div>
                    <?php endif; ?>

                    <?php if ($currentRoom !== null): ?>
                        <?php
                        $roomName = htmlspecialchars($currentRoom['name'] ?? 'Partie #' . ($currentRoom['gid'] ?? ''));
                        $roomId = htmlspecialchars((string)($currentRoom['gid'] ?? ''));
                        ?>
                        <div>
                            <h2>Salon : <?= $roomName ?></h2>
                            <?php if ($roomId !== ''): ?>
                                <p>Code du salon : #<?= $roomId ?></p>
                            <?php endif; ?>
                            <p>En attente d'un joueur adverse...</p>
                            <a href="/lobby?action=leave_room">Quitter le salon</a>
                        </div>
                    <?php else: ?>
                        <p>Rejoignez un salon ou créez-en un pour commencer.</p>

                        <div>
                            <!-- Créer un salon -->
                            <div>
                                <h3>Créer un salon</h3>
                                <form action="/lobby?action=create_room" method="POST">
                                    <label for="room_name">Nom de la partie</label>
                                    <input
                                        type="text"
                                        id="room_name"
                                        name="room_name"
                                        placeholder="Nom de la partie"
                                        required
                                    >
                                    <button type="submit">Créer</button>
                                </form>
                            </div>

                            <!-- Liste des salons -->
                            <div>
                                <h3>Salons disponibles</h3>
                                <?php if (empty($rooms)): ?>
                                    <p>Aucun salon disponible.</p>
                                <?php else: ?>
                                    <div>
                                        <?php foreach ($rooms as $room): ?>
                                            <div>
                                                <span>
                                                    <?= htmlspecialchars($room['name'] ?? 'Partie #' . $room['gid']) ?>
                                                </span>
                                                <a
                                                    href="/lobby?action=join_room&room_id=<?= urlencode((string)$room['gid']) ?>"
                                                >
                                                    Rejoindre
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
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
