--
-- Table pour stocker le plateau et les parties du jeu "Qui est-ce ?"
-- À exécuter sur la base de données PostgreSQL (phpPgAdmin ou psql)
-- Note : nécessite que les tables public.users et public.characters existent déjà.
--

CREATE TABLE IF NOT EXISTS public.board (
    id SERIAL PRIMARY KEY,
    player1_id INTEGER NOT NULL,
    player2_id INTEGER,
    player1_character INTEGER,
    player2_character INTEGER,
    player1_grid JSONB NOT NULL DEFAULT '{"flipped_cards": [], "remaining_count": 24}'::jsonb,
    player2_grid JSONB NOT NULL DEFAULT '{"flipped_cards": [], "remaining_count": 24}'::jsonb,
    turn INTEGER,
    winner_id INTEGER,
    status VARCHAR(20) NOT NULL DEFAULT 'waiting',
    data TEXT,
    room_name VARCHAR(100),
    started_at TIMESTAMP,

    -- Clés étrangères vers les utilisateurs (table users)
    CONSTRAINT fk_board_player1 FOREIGN KEY (player1_id) REFERENCES public.users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_board_player2 FOREIGN KEY (player2_id) REFERENCES public.users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_board_turn FOREIGN KEY (turn) REFERENCES public.users(user_id) ON DELETE SET NULL,
    CONSTRAINT fk_board_winner FOREIGN KEY (winner_id) REFERENCES public.users(user_id) ON DELETE SET NULL,

    -- Clés étrangères vers les personnages (table characters)
    CONSTRAINT fk_board_player1_character FOREIGN KEY (player1_character) REFERENCES public.characters(id) ON DELETE RESTRICT,
    CONSTRAINT fk_board_player2_character FOREIGN KEY (player2_character) REFERENCES public.characters(id) ON DELETE RESTRICT,

    -- Interdit à un joueur de jouer contre lui-même
    CONSTRAINT chk_board_distinct_players CHECK (player1_id <> player2_id)
);

-- Index B-Tree pour accélérer les recherches (lobby, polling, historique)
CREATE INDEX IF NOT EXISTS idx_board_player1 ON public.board (player1_id);
CREATE INDEX IF NOT EXISTS idx_board_player2 ON public.board (player2_id);
CREATE INDEX IF NOT EXISTS idx_board_winner ON public.board (winner_id);
CREATE INDEX IF NOT EXISTS idx_board_status ON public.board (status);

-- Propriétaire et droits d'accès pour AlwaysData
ALTER TABLE public.board OWNER TO mathiasm;
GRANT ALL ON TABLE public.board TO mathiasm_bd_web_admin;
GRANT ALL ON SEQUENCE public.board_id_seq TO mathiasm_bd_web_admin;
