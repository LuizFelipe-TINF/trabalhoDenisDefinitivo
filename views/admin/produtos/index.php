<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = 'Produtos'; $texto = 'Itens exibidos na vitrine pública do site.'; $trilha = 'Produtos'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Lista de produtos">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <div class="vitrine-acoes">
            <a class="botao botao-escuro" href="/los-pollos-tech/admin/produtos/cadastrar">Cadastrar produto</a>
        </div>

        <?php if (empty($produtos)): ?>
            <p class="filtros-vazio">Nenhum produto cadastrado.</p>
        <?php else: ?>
            <div class="tabela-rolagem">
                <table class="tabela">
                    <thead>
                        <tr><th>ID</th><th>Imagem</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Cadastro</th><th>Ações</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                            <tr>
                                <td><?= (int) $p['id'] ?></td>
                                <td>
                                    <?php if ($p['imagem']): ?>
                                        <img class="tabela-imagem" src="/los-pollos-tech/<?= htmlspecialchars($p['imagem']) ?>" alt="">
                                    <?php else: ?>
                                        <span class="tabela-imagem tabela-sem-imagem" aria-hidden="true"></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['nome']) ?></td>
                                <td><?= htmlspecialchars($p['categoria']) ?></td>
                                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                                <td><?= date('d/m/Y', strtotime($p['criado_em'])) ?></td>
                                <td>
                                    <div class="tabela-acoes">
                                        <a class="link-forte" href="/los-pollos-tech/admin/produtos/ver?id=<?= (int) $p['id'] ?>">Ver</a>
                                        <a class="link-forte" href="/los-pollos-tech/admin/produtos/editar?id=<?= (int) $p['id'] ?>">Editar</a>
                                        <form method="POST" action="/los-pollos-tech/admin/produtos/excluir?id=<?= (int) $p['id'] ?>" onsubmit="return confirm('Excluir este produto?');">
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
