<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Painel administrativo'; $texto = 'Gerencie a vitrine de produtos, as categorias e os usuários do painel.'; $trilha = 'Painel'; $tema = 'escuro';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Resumo">
    <div class="container">
        <?php include __DIR__ . '/menu.php'; ?>

        <ul class="painel-numeros">
            <li>
                <?php $icone = 'pasta'; include __DIR__ . '/../layout/icone.php'; ?>
                <strong><?= $totalProdutos ?></strong>
                <span>Produtos</span>
                <a class="link-forte" href="/los-pollos-tech/admin/produtos">Gerenciar produtos</a>
            </li>
            <li>
                <?php $icone = 'engrenagem'; include __DIR__ . '/../layout/icone.php'; ?>
                <strong><?= $totalCategorias ?></strong>
                <span>Categorias</span>
                <a class="link-forte" href="/los-pollos-tech/admin/categorias">Gerenciar categorias</a>
            </li>
            <li>
                <?php $icone = 'escudo'; include __DIR__ . '/../layout/icone.php'; ?>
                <strong><?= $totalUsuarios ?></strong>
                <span>Usuários</span>
                <a class="link-forte" href="/los-pollos-tech/admin/usuarios">Gerenciar usuários</a>
            </li>
        </ul>

        <div class="vitrine-acoes">
            <a class="botao botao-escuro" href="/los-pollos-tech/admin/produtos/cadastrar">Cadastrar produto</a>
            <a class="botao botao-contorno" href="/los-pollos-tech/produtos">Ver vitrine pública</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
