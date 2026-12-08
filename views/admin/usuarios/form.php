<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = 'Cadastrar usuário'; $texto = 'A senha é guardada apenas como hash. Ninguém, nem a diretoria, consegue lê-la.'; $trilha = 'Usuários'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Formulário de usuário">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <form class="formulario painel-estreito" method="POST" action="/los-pollos-tech/admin/usuarios/cadastrar">
            <?php include __DIR__ . '/../../layout/csrf.php'; ?>
            <div class="campo">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" required maxlength="100" value="<?= htmlspecialchars($nome) ?>">
            </div>
            <div class="campo">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" required maxlength="150" value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="campo">
                <label for="senha">Senha (mínimo 8 caracteres)</label>
                <input id="senha" name="senha" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="campo">
                <label for="confirmacao">Confirmar senha</label>
                <input id="confirmacao" name="confirmacao" type="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="vitrine-acoes">
                <button type="submit" class="botao botao-escuro">Salvar</button>
                <a class="botao botao-contorno" href="/los-pollos-tech/admin/usuarios">Cancelar</a>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
