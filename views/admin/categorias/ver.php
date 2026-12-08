<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = $categoria['nome']; $texto = 'Detalhes da categoria.'; $trilha = 'Categorias'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Detalhes da categoria">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <aside class="ficha painel-estreito" aria-label="Dados da categoria">
            <dl>
                <div><dt>ID</dt><dd><?= (int) $categoria['id'] ?></dd></div>
                <div><dt>Nome</dt><dd><?= htmlspecialchars($categoria['nome']) ?></dd></div>
                <div><dt>Descrição</dt><dd><?= htmlspecialchars($categoria['descricao'] ?: '-') ?></dd></div>
                <div><dt>Produtos vinculados</dt><dd><?= $totalProdutos ?></dd></div>
                <div><dt>Cadastrada em</dt><dd><?= date('d/m/Y H:i', strtotime($categoria['criado_em'])) ?></dd></div>
            </dl>
            <div class="vitrine-acoes">
                <a class="botao botao-escuro" href="/los-pollos-tech/admin/categorias/editar?id=<?= (int) $categoria['id'] ?>">Editar</a>
                <a class="botao botao-contorno" href="/los-pollos-tech/admin/categorias">Voltar</a>
            </div>
        </aside>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
