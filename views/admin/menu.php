<?php
$menuAdmin = [
    '/admin'            => 'Painel',
    '/admin/produtos'   => 'Produtos',
    '/admin/categorias' => 'Categorias',
    '/admin/usuarios'   => 'Usuários',
];
$uriAtual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<div class="painel-barra">
    <nav class="filtros" aria-label="Área administrativa">
        <?php foreach ($menuAdmin as $link => $rotulo): ?>
            <a class="filtro" href="/los-pollos-tech<?= $link ?>"<?= $uriAtual === '/los-pollos-tech' . $link ? ' aria-current="page"' : '' ?>><?= $rotulo ?></a>
        <?php endforeach; ?>
    </nav>
    <form class="painel-sair" method="POST" action="/los-pollos-tech/admin/sair">
        <?php include __DIR__ . '/../layout/csrf.php'; ?>
        <span><?php $icone = 'cadeado'; include __DIR__ . '/../layout/icone.php'; ?> <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
        <button type="submit" class="botao botao-contorno">Sair</button>
    </form>
</div>
<?php include __DIR__ . '/../layout/mensagem.php'; ?>
