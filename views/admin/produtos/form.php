<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = $tituloPagina; $texto = 'Preencha os dados do produto. Imagens JPG, PNG ou WEBP de até 2 MB.'; $trilha = 'Produtos'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
$acao = $produto['id'] ? '/los-pollos-tech/admin/produtos/editar?id=' . (int) $produto['id'] : '/los-pollos-tech/admin/produtos/cadastrar';
?>

<section class="secao painel" aria-label="Formulário de produto">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <?php if (empty($categorias)): ?>
            <p class="filtros-vazio">Cadastre uma categoria antes de cadastrar produtos.</p>
            <a class="botao botao-escuro" href="/los-pollos-tech/admin/categorias/cadastrar">Cadastrar categoria</a>
        <?php else: ?>
            <form class="formulario painel-estreito" method="POST" action="<?= $acao ?>" enctype="multipart/form-data">
                <?php include __DIR__ . '/../../layout/csrf.php'; ?>
                <div class="campo">
                    <label for="nome">Nome</label>
                    <input id="nome" name="nome" type="text" required maxlength="120" value="<?= htmlspecialchars($produto['nome']) ?>">
                </div>
                <div class="campo">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Escolha uma categoria</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"<?= (int) $produto['categoria_id'] === (int) $c['id'] ? ' selected' : '' ?>><?= htmlspecialchars($c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo">
                    <label for="preco">Preço (R$)</label>
                    <input id="preco" name="preco" type="number" required min="0" step="0.01" value="<?= htmlspecialchars($produto['preco']) ?>">
                </div>
                <div class="campo">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="6" required maxlength="5000"><?= htmlspecialchars($produto['descricao']) ?></textarea>
                </div>
                <div class="campo">
                    <label for="imagem"><?= $produto['imagem'] ? 'Substituir imagem (opcional)' : 'Imagem (opcional)' ?></label>
                    <?php if ($produto['imagem']): ?>
                        <img class="tabela-imagem" src="/los-pollos-tech/<?= htmlspecialchars($produto['imagem']) ?>" alt="Imagem atual">
                    <?php endif; ?>
                    <input id="imagem" name="imagem" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>
                <div class="vitrine-acoes">
                    <button type="submit" class="botao botao-escuro">Salvar</button>
                    <a class="botao botao-contorno" href="/los-pollos-tech/admin/produtos">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
