<?php
namespace src\controllers\board;

use src\views\board\PlayerWinView;

use src\models\UserModel;

/**
 * Controller for displaying the victory screen when a player wins the game.
 */
class PlayerWinController {
    /**
     * Render the victory view with the winner's name and secret character.
     *
     * @return void
     */
    public function execute() {
        // On appelle la BD pour vérifier qui à gagné
        // TODO: Lire la BD
        $winner_id = 00000;
        $secretCharacter = '';

        // On récupère le nom du joueur gagnant a partit de son id
        // TODO: Lire la BD
        $winner_name = '';

        // Affichage de la vue de victoire du joueur
        (new PlayerWinView())->show($winner_name, $secretCharacter);
    }
}