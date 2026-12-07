<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
validate_csrf();

$data = [
    'titulo' => trim($_POST['titulo'] ?? ''), 'genero' => trim($_POST['genero'] ?? ''),
    'diretor' => trim($_POST['diretor'] ?? ''), 'ano_lancamento' => (int) ($_POST['ano_lancamento'] ?? 0),
    'duracao_minutos' => (int) ($_POST['duracao_minutos'] ?? 0), 'capa_url' => trim($_POST['capa_url'] ?? ''),
    'sinopse' => trim($_POST['sinopse'] ?? ''),
];
if (!$data['titulo'] || !$data['genero'] || !$data['diretor'] || $data['ano_lancamento'] < 1888 || $data['ano_lancamento'] > 2100 || $data['duracao_minutos'] < 1 || $data['duracao_minutos'] > 1000 || ($data['capa_url'] && !filter_var($data['capa_url'], FILTER_VALIDATE_URL))) {
    flash('Confira os campos obrigatórios e a URL da capa.', 'error'); header('Location: form.php' . (!empty($_POST['id']) ? '?id=' . (int) $_POST['id'] : '')); exit;
}
if (!empty($_POST['id'])) {
    $data['id'] = (int) $_POST['id'];
    $sql = 'UPDATE filmes SET titulo=:titulo, genero=:genero, diretor=:diretor, ano_lancamento=:ano_lancamento, duracao_minutos=:duracao_minutos, capa_url=:capa_url, sinopse=:sinopse WHERE id=:id';
    $pdo->prepare($sql)->execute($data); flash('Filme atualizado com sucesso.');
} else {
    $sql = 'INSERT INTO filmes (titulo, genero, diretor, ano_lancamento, duracao_minutos, capa_url, sinopse) VALUES (:titulo, :genero, :diretor, :ano_lancamento, :duracao_minutos, :capa_url, :sinopse)';
    $pdo->prepare($sql)->execute($data); flash('Filme cadastrado com sucesso.');
}
header('Location: index.php');

