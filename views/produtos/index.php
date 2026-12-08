<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Produtos da casa'; $texto = 'Equipamentos e pacotes prontos para levar. Escolha uma categoria para filtrar.'; $trilha = 'Produtos';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao vitrine-produtos" aria-label="Produtos">
    <div class="container">
        <?php if (!empty($categorias)): ?>
            <nav class="filtros" aria-label="Filtrar por categoria">
                <a class="filtro" href="/los-pollos-tech/produtos"<?= !$categoriaAtual ? ' aria-current="page"' : '' ?>>Todos</a>
                <?php foreach ($categorias as $c): ?>
                    <a class="filtro" href="/los-pollos-tech/produtos?categoria=<?= (int) $c['id'] ?>"<?= $categoriaAtual && (int) $categoriaAtual['id'] === (int) $c['id'] ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($c['nome']) ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <?php if ($categoriaAtual && !empty($categoriaAtual['descricao'])): ?>
            <p class="cabecalho-texto"><?= htmlspecialchars($categoriaAtual['descricao']) ?></p>
        <?php endif; ?>

        <?php if (empty($produtos)): ?>
            <p class="filtros-vazio"><?= $categoriaAtual ? 'Nenhum produto nesta categoria por enquanto.' : 'Nenhum produto cadastrado por enquanto. Volte em breve.' ?></p>
        <?php else: ?>
            <ul class="produtos-grade">
                <?php foreach ($produtos as $p): ?>
                    <li class="produto-cartao">
                        <a href="/los-pollos-tech/produtos/ver?id=<?= (int) $p['id'] ?>">
                            <?php if ($p['imagem']): ?>
                                <img class="produto-imagem" src="/los-pollos-tech/<?= htmlspecialchars($p['imagem']) ?>" alt="" loading="lazy">
                            <?php else: ?>
                                <span class="produto-imagem produto-sem-imagem"><?php $icone = 'frasco'; include __DIR__ . '/../layout/icone.php'; ?></span>
                            <?php endif; ?>
                            <span class="cardapio-numero"><?= htmlspecialchars($p['categoria']) ?></span>
                            <strong class="produto-nome"><?= htmlspecialchars($p['nome']) ?></strong>
                            <span class="produto-resumo"><?= htmlspecialchars(mb_strimwidth($p['descricao'], 0, 120, '...')) ?></span>
                            <span class="produto-preco">R$ <?= number_format($p['preco'], 2, ',', '.') ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../layout/chamada.php'; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
