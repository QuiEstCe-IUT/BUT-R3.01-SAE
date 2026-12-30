<?php

namespace tests\phpunit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use src\models\BoardModel;

#[CoversClass(BoardModel::class)]
class BoardModelTest extends TestCase
{
    public function testDefaultValues(): void
    {
        $board = new BoardModel();
        $this->assertNull($board->getId());
        $this->assertNull($board->getPlayer1Id());
        $this->assertNull($board->getPlayer2Id());
        $this->assertNull($board->getPlayer1Character());
        $this->assertNull($board->getPlayer2Character());
        $this->assertSame(BoardModel::DEFAULT_GRID, $board->getPlayer1Grid());
        $this->assertSame(BoardModel::DEFAULT_GRID, $board->getPlayer2Grid());
        $this->assertNull($board->getTurn());
        $this->assertNull($board->getWinnerId());
        $this->assertSame(BoardModel::STATUS_WAITING, $board->getStatus());
        $this->assertNull($board->getData());
        $this->assertNull($board->getRoomName());
        $this->assertNull($board->getStartedAt());
    }

    public function testSettersAndGetters(): void
    {
        $board = new BoardModel();

        $board->setPlayer1Id(10);
        $this->assertSame(10, $board->getPlayer1Id());

        $board->setPlayer2Id(20);
        $this->assertSame(20, $board->getPlayer2Id());

        $board->setPlayer1Character(3);
        $this->assertSame(3, $board->getPlayer1Character());

        $board->setPlayer2Character(7);
        $this->assertSame(7, $board->getPlayer2Character());

        $grid1 = ['flipped_cards' => [1, 4], 'remaining_count' => 22];
        $board->setPlayer1Grid($grid1);
        $this->assertSame($grid1, $board->getPlayer1Grid());

        $grid2 = ['flipped_cards' => [2], 'remaining_count' => 23];
        $board->setPlayer2Grid($grid2);
        $this->assertSame($grid2, $board->getPlayer2Grid());

        $board->setTurn(20);
        $this->assertSame(20, $board->getTurn());

        $board->setWinnerId(10);
        $this->assertSame(10, $board->getWinnerId());

        $board->setStatus(BoardModel::STATUS_PLAYING);
        $this->assertSame(BoardModel::STATUS_PLAYING, $board->getStatus());

        $board->setData("Est-ce qu'il a des lunettes ?");
        $this->assertSame("Est-ce qu'il a des lunettes ?", $board->getData());

        $board->setRoomName('Salon IUT');
        $this->assertSame('Salon IUT', $board->getRoomName());

        $board->setStartedAt('2026-12-30 16:00:00');
        $this->assertSame('2026-12-30 16:00:00', $board->getStartedAt());
    }

    public function testHydrate(): void
    {
        $row = [
            'id'                => 42,
            'player1_id'        => 1,
            'player2_id'        => 2,
            'player1_character' => 5,
            'player2_character' => 12,
            'player1_grid'      => '{"flipped_cards":[2,5],"remaining_count":22}',
            'player2_grid'      => ['flipped_cards' => [9], 'remaining_count' => 23],
            'turn'              => 2,
            'winner_id'         => null,
            'status'            => BoardModel::STATUS_PLAYING,
            'data'              => 'Dernière réponse : Oui',
            'room_name'         => 'Partie test',
            'started_at'        => '2026-12-30 16:15:00',
        ];

        $board = BoardModel::hydrate($row);

        $this->assertSame(42, $board->getId());
        $this->assertSame(1, $board->getPlayer1Id());
        $this->assertSame(2, $board->getPlayer2Id());
        $this->assertSame(5, $board->getPlayer1Character());
        $this->assertSame(12, $board->getPlayer2Character());
        $this->assertSame(['flipped_cards' => [2, 5], 'remaining_count' => 22], $board->getPlayer1Grid());
        $this->assertSame(['flipped_cards' => [9], 'remaining_count' => 23], $board->getPlayer2Grid());
        $this->assertSame(2, $board->getTurn());
        $this->assertNull($board->getWinnerId());
        $this->assertSame(BoardModel::STATUS_PLAYING, $board->getStatus());
        $this->assertSame('Dernière réponse : Oui', $board->getData());
        $this->assertSame('Partie test', $board->getRoomName());
        $this->assertSame('2026-12-30 16:15:00', $board->getStartedAt());
    }
}
