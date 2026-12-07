<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf();
    $pdo->prepare('DELETE FROM filmes WHERE id = :id')->execute(['id' => (int) ($_POST['id'] ?? 0)]);
    flash('Filme excluído do catálogo.');
}
header('Location: index.php');

