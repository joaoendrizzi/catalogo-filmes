CREATE DATABASE IF NOT EXISTS cine_catalogo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cine_catalogo;

CREATE TABLE filmes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    genero VARCHAR(80) NOT NULL,
    diretor VARCHAR(120) NOT NULL,
    ano_lancamento SMALLINT UNSIGNED NOT NULL,
    duracao_minutos SMALLINT UNSIGNED NOT NULL,
    capa_url VARCHAR(500) NULL,
    sinopse TEXT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO filmes (titulo, genero, diretor, ano_lancamento, duracao_minutos, sinopse) VALUES
('Interestelar', 'Ficção científica', 'Christopher Nolan', 2014, 169, 'Uma missão espacial em busca de um novo lar para a humanidade.'),
('A Viagem de Chihiro', 'Animação', 'Hayao Miyazaki', 2001, 125, 'Uma menina atravessa um mundo mágico para salvar seus pais.');

