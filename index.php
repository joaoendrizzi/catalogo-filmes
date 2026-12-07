<?php
require __DIR__ . '/bootstrap.php';

$search = trim($_GET['busca'] ?? '');
if ($search !== '') {
    $statement = $pdo->prepare('SELECT * FROM filmes WHERE titulo LIKE :busca OR genero LIKE :busca OR diretor LIKE :busca ORDER BY criado_em DESC');
    $statement->execute(['busca' => "%{$search}%"]);
} else {
    $statement = $pdo->query('SELECT * FROM filmes ORDER BY criado_em DESC');
}
$filmes = $statement->fetchAll();
$flash = pull_flash();
$title = 'Meus filmes';
require __DIR__ . '/header.php';
?>

<section class="hero">
    <div><p class="eyebrow">Minha lista</p><h1>Filmes que eu gosto.</h1></div>
    <form class="search" method="get"><input name="busca" value="<?= e($search) ?>" placeholder="Buscar título, gênero ou diretor"><button>Buscar</button></form>
</section>

<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>

<?php if (!$filmes): ?>
    <section class="empty"><h2>Nenhum filme por aqui</h2><p>Adicione um filme para começar sua lista.</p><a class="button primary" href="form.php">Adicionar filme</a></section>
<?php else: ?>
    <p class="result-count"><?= count($filmes) ?> filme(s)<?= $search ? ' encontrado(s)' : ' no catálogo' ?></p>
    <section class="grid">
    <?php foreach ($filmes as $filme): ?>
        <article class="card">
            <div class="poster"><?= $filme['capa_url'] ? '<img src="' . e($filme['capa_url']) . '" alt="Capa de ' . e($filme['titulo']) . '">' : '<span>🎬</span>' ?></div>
            <div class="card-body"><div class="card-heading"><h2><?= e($filme['titulo']) ?></h2><span class="year"><?= e((string) $filme['ano_lancamento']) ?></span></div>
            <p class="meta"><?= e($filme['genero']) ?> · <?= e($filme['duracao_minutos']) ?> min</p>
            <p class="director">Direção: <?= e($filme['diretor']) ?></p>
            <?php if ($filme['sinopse']): ?><p class="synopsis"><?= e($filme['sinopse']) ?></p><?php endif; ?>
            <div class="actions"><a href="form.php?id=<?= e((string) $filme['id']) ?>">Editar</a><form method="post" action="delete.php" onsubmit="return confirm('Excluir este filme do catálogo?');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e((string) $filme['id']) ?>"><button class="link-danger">Excluir</button></form></div>
            </div>
        </article>
    <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

