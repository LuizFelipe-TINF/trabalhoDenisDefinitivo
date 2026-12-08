<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = $tituloPagina; $texto = 'Preencha os dados da categoria.'; $trilha = 'Categorias'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
$acao = $categoria['id'] ? '/los-pollos-tech/admin/categorias/editar?id=' . (int) $categoria['id'] : '/los-pollos-tech/admin/categorias/cadastrar';
?>

<section class="secao painel" aria-label="Formulário de categoria">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <form class="formulario painel-estreito" method="POST" action="<?= $acao ?>">
            <?php include __DIR__ . '/../../layout/csrf.php'; ?>
            <div class="campo">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" required maxlength="80" value="<?= htmlspecialchars($categoria['nome']) ?>">
            </div>
            <div class="campo">
                <label for="descricao">Descrição (opcional)</label>
                <textarea id="descricao" name="descricao" rows="4" maxlength="255"><?= htmlspecialchars($categoria['descricao'] ?? '') ?></textarea>
            </div>
            <div class="vitrine-acoes">
                <button type="submit" class="botao botao-escuro">Salvar</button>
                <a class="botao botao-contorno" href="/los-pollos-tech/admin/categorias">Cancelar</a>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
