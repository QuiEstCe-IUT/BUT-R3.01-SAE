<?php
namespace src\controllers\board;

use src\views\board\LobbyView;
use src\models\board\BoardModel;

/**
 * Controller for handling the game lobby.
 */
class LobbyController {
    /**
     * Executes the lobby logic.
     *
     * @return void
     */
    public function execute(): void {
        if (!isset($_SESSION['suid'])) {
            header('Location: /user/login');
            exit;
        }

        $action = $_GET['action'] ?? null;

        if ($action === 'create_room') {
            if ($_SESSION['gid'] !== null) {
                // On n'est pas actuellement dans un salon, donc on en créer un
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    return;
                }

                $roomName = $_POST['room_name'] ?? null;
                if (!is_string($roomName) || trim($roomName) === '') {
                    http_response_code(400);
                    echo 'Le nom du salon est obligatoire.';
                    return;
                }

                $roomName = trim($roomName);
                $createdRoomId = null;

                // On créer le salon en base avec son nom et l'utilisateur connecté comme créateur,
                // puis récupérer son identifiant.
                $createdRoomId = BoardModel::createGame($_SESSION['suid'], null, BoardModel::STATUS_LOBBY);
                $_SESSION['gid'] = $createdRoomId; // On stocke l'id de la partie actuelle

                if ($createdRoomId !== null && $createdRoomId !== false) {
                    // La partie n'a pas pu être créer
                    header('Location: /board/lobby');
                    exit;
                }
            } else {
                // On est actuellement dans un salon, on vérifie le nombre de joueur et si il y'a nous et un autre joueur on commence la partie
                // TODO : On va chercher les joueurs dans la partie depuis la BD
                $p1 = null;
                $p2 = null;

                if (($p1 == $_SESSION['suid'] || $p2 == $_SESSION['suid']) && ($p1 !== null && $p2 !== null)) {
                    header('Location: /board/pick');
                    exit;
                }
            }
        } elseif ($action === 'join_room') {
            $roomId = filter_input(INPUT_GET, 'room_id', FILTER_VALIDATE_INT);
            if ($roomId === false || $roomId === null) {
                http_response_code(400);
                return;
            }

            // On récupère le salon correspondant à cet identifiant en base.
            $room = BoardModel::getGameById($roomId);

            if ($room !== null) {
                $roomAvailable = false;
                // On Vérifie que le salon attend un deuxième joueur et que l'utilisateur n'en fait pas déjà partie.
                if ($room['game_status'] === BoardModel::STATUS_LOBBY && $room['p1'] !== $_SESSION['suid'] && $room['p2'] === null) {
                    $roomAvailable = true;
                }

                if ($roomAvailable) {
                    // Inscrire l'utilisateur connecté comme deuxième joueur en base.
                    BoardModel::joinBoard($roomId, $_SESSION['suid']);
                    $_SESSION['gid'] = $roomId; // On stocke l'id de la partie actuelle

                    // TODO: Enregistrer l'heure de début de la partie (durée maximale : 30 minutes).

                    // Rediriger vers le choix du personnage secret.
                    header('Location: /board/pick');
                    exit;
                }
            } else {
                // TODO: Signaler que le salon n'existe plus et rediriger vers la liste des salons.

            }
        } elseif ($action === 'leave_room') {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                return;
            }

            $roomId = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);
            if ($roomId === false || $roomId === null) {
                http_response_code(400);
                return;
            }

            // TODO: Vérifier que le salon appartient à l'utilisateur et qu'il attend encore un adversaire.
            // TODO: Supprimer ou annuler le salon en base.
            header('Location: /board/lobby');
            exit;
        } elseif ($action !== null) {
            http_response_code(404);
            return;
        }

        $rooms = [];
        // TODO: Récupérer en base les salons ouverts et rejoignables.
        $currentRoom = null;
        // TODO: Récupérer le salon créé par l'utilisateur s'il attend encore un adversaire.
        // Il doit contenir au minimum les clés 'id' et 'name' attendues par la vue.

        (new LobbyView())->show($rooms, $currentRoom);
    }
}
