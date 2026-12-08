<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = $produto['nome']; $texto = 'Detalhes do produto.'; $trilha = 'Produtos'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Detalhes do produto">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <div class="servico-grade">
            <div class="servico-texto">
                <?php if ($produto['imagem']): ?>
                    <img class="produto-imagem" src="/los-pollos-tech/<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                <?php endif; ?>
                <p class="servico-descricao"><?= nl2br(htmlspecialchars($produto['descricao'])) ?></p>
            </div>
            <aside class="ficha" aria-label="Dados do produto">
                <p class="ficha-metrica"><strong>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></strong><span>Preço de vitrine</span></p>
                <dl>
                    <div><dt>ID</dt><dd><?= (int) $produto['id'] ?></dd></div>
                    <div><dt>Categoria</dt><dd><?= htmlspecialchars($produto['categoria']) ?></dd></div>
                    <div><dt>Cadastrado em</dt><dd><?= date('d/m/Y H:i', strtotime($produto['criado_em'])) ?></dd></div>
                </dl>
                <div class="vitrine-acoes">
                    <a class="botao botao-escuro" href="/los-pollos-tech/admin/produtos/editar?id=<?= (int) $produto['id'] ?>">Editar</a>
                    <a class="botao botao-contorno" href="/los-pollos-tech/admin/produtos">Voltar</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
