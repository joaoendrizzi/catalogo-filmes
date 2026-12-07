<?php
require __DIR__ . '/bootstrap.php';

$filme = ['id' => '', 'titulo' => '', 'genero' => '', 'diretor' => '', 'ano_lancamento' => '', 'duracao_minutos' => '', 'sinopse' => '', 'capa_url' => ''];
if (isset($_GET['id'])) {
    $statement = $pdo->prepare('SELECT * FROM filmes WHERE id = :id');
    $statement->execute(['id' => (int) $_GET['id']]);
    $filme = $statement->fetch();
    if (!$filme) { http_response_code(404); exit('Filme não encontrado.'); }
}
$title = $filme['id'] ? 'Editar filme' : 'Adicionar filme';
require __DIR__ . '/header.php';
?>
<section class="form-page"><p class="eyebrow">Cadastro</p><h1><?= e($title) ?></h1>
<form class="film-form" method="post" action="save.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e((string) $filme['id']) ?>">
    <label>Título *<input required maxlength="150" name="titulo" value="<?= e($filme['titulo']) ?>"></label>
    <div class="two-columns"><label>Gênero *<input required maxlength="80" name="genero" placeholder="Ex.: Ficção científica" value="<?= e($filme['genero']) ?>"></label><label>Diretor(a) *<input required maxlength="120" name="diretor" value="<?= e($filme['diretor']) ?>"></label></div>
    <div class="two-columns"><label>Ano de lançamento *<input required type="number" min="1888" max="2100" name="ano_lancamento" value="<?= e((string) $filme['ano_lancamento']) ?>"></label><label>Duração (minutos) *<input required type="number" min="1" max="1000" name="duracao_minutos" value="<?= e((string) $filme['duracao_minutos']) ?>"></label></div>
    <label>URL da capa <input type="url" maxlength="500" name="capa_url" placeholder="https://..." value="<?= e($filme['capa_url']) ?>"></label>
    <label>Sinopse <textarea name="sinopse" maxlength="1000" rows="5" placeholder="Conte brevemente sobre o filme."><?= e($filme['sinopse']) ?></textarea></label>
    <div class="form-actions"><a href="index.php">Cancelar</a><button class="button primary">Salvar filme</button></div>
</form></section>
<?php require __DIR__ . '/footer.php'; ?>

