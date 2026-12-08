<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$p = $produto;
?>
<header class="cabecalho cabecalho-amarelo">
    <div class="container">
        <nav class="trilha" aria-label="Você está em">
            <a href="/los-pollos-tech/">Início</a>
            <span aria-hidden="true">/</span>
            <a href="/los-pollos-tech/produtos">Produtos</a>
            <span aria-hidden="true">/</span>
            <a href="/los-pollos-tech/produtos?categoria=<?= (int) $p['categoria_id'] ?>"><?= htmlspecialchars($p['categoria']) ?></a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= htmlspecialchars($p['nome']) ?></span>
        </nav>
        <h1 class="cabecalho-titulo"><?= htmlspecialchars($p['nome']) ?></h1>
    </div>
</header>

<section class="secao servico" aria-label="Detalhes do produto">
    <div class="container servico-grade">
        <div class="servico-texto">
            <?php if ($p['imagem']): ?>
                <img class="produto-imagem" src="/los-pollos-tech/<?= htmlspecialchars($p['imagem']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <?php endif; ?>
            <h2 class="titulo-secao">Sobre o produto</h2>
            <p class="servico-descricao"><?= nl2br(htmlspecialchars($p['descricao'])) ?></p>
        </div>

        <aside class="ficha" aria-label="Resumo do produto">
            <p class="ficha-metrica"><strong>R$ <?= number_format($p['preco'], 2, ',', '.') ?></strong><span>Preço à vista, sem perguntas.</span></p>
            <dl>
                <div><dt>Categoria</dt><dd><?= htmlspecialchars($p['categoria']) ?></dd></div>
                <div><dt>Na vitrine desde</dt><dd><?= date('d/m/Y', strtotime($p['criado_em'])) ?></dd></div>
            </dl>
            <a class="botao botao-escuro botao-largo" href="/los-pollos-tech/contato?assunto=outro">Falar com um representante</a>
            <a class="link-forte" href="/los-pollos-tech/produtos"><?php $icone = 'voltar'; include __DIR__ . '/../layout/icone.php'; ?> Voltar aos produtos</a>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
