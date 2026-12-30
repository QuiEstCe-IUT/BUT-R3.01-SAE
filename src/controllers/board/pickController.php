<?php
namespace src\controllers\board;

use src\views\board\PickView;
use src\models\board\BoardModel;

class PickController {
    

    public function execute() : void {
        // TODO : Aller chercher dans la BD les characters du board ?
        $characters = [
            ['id' => 1, 'name' => 'Prost'],
            ['id' => 2, 'name' => 'Casali']
        ]; 
        
        (new PickView())->show($characters);
    }

    // 2. On va traiter le choix du joueur
    public function selectCharacter() : void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['character_id'])) {
            $characterId = $_POST['character_id'];
            
            // On stocke en BD et en session le choix en session par exemple (l'id du perso choisis)
            $_SESSION['selected_character'] = $characterId;
            // TODO : Stocker en BD le choix de personnage


            // TODO: Vérifier si l'autre joueur à finis de choisir son personnage
            $otherPlayerChoosed = false;


            if (otherPlayerChoosed == true) {
                // On redirige vers la suite du jeu
                header('Location: /board/choose');
                exit();
            } else {
                // TODO : Afficher la vue disant que l'autre joueur est toujours en train de choisir son personnage

            }
        }
    }
}
