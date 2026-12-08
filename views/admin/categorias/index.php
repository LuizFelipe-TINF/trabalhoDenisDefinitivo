<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = 'Categorias'; $texto = 'Organize os produtos da vitrine por categoria.'; $trilha = 'Categorias'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Lista de categorias">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <div class="vitrine-acoes">
            <a class="botao botao-escuro" href="/los-pollos-tech/admin/categorias/cadastrar">Cadastrar categoria</a>
        </div>

        <?php if (empty($categorias)): ?>
            <p class="filtros-vazio">Nenhuma categoria cadastrada.</p>
        <?php else: ?>
            <div class="tabela-rolagem">
                <table class="tabela">
                    <thead>
                        <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Produtos</th><th>Ações</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $c): ?>
                            <tr>
                                <td><?= (int) $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['nome']) ?></td>
                                <td><?= htmlspecialchars($c['descricao'] ?? '') ?></td>
                                <td><?= (int) $c['total_produtos'] ?></td>
                                <td>
                                    <div class="tabela-acoes">
                                        <a class="link-forte" href="/los-pollos-tech/admin/categorias/ver?id=<?= (int) $c['id'] ?>">Ver</a>
                                        <a class="link-forte" href="/los-pollos-tech/admin/categorias/editar?id=<?= (int) $c['id'] ?>">Editar</a>
                                        <form method="POST" action="/los-pollos-tech/admin/categorias/excluir?id=<?= (int) $c['id'] ?>" onsubmit="return confirm('Excluir esta categoria?');">
                                            <?php include __DIR__ . '/../../layout/csrf.php'; ?>
                                            <button type="submit" class="tabela-excluir">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
