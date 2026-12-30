--
-- Table pour stocker les personnages du jeu "Qui est-ce ?"
-- À exécuter sur la base de données PostgreSQL (phpPgAdmin ou psql)
--

CREATE TABLE IF NOT EXISTS public.characters (
    id SERIAL PRIMARY KEY,
    name VARCHAR(64) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(64) NOT NULL
);


ALTER TABLE public.characters OWNER TO mathiasm;
GRANT ALL ON TABLE public.characters TO mathiasm_bd_web_admin;
GRANT ALL ON SEQUENCE public.characters_id_seq TO mathiasm_bd_web_admin;
