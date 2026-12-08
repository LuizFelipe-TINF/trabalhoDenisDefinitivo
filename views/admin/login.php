<?php include __DIR__ . '/../layout/header.php'; ?>
<?php
$titulo = 'Acesso administrativo'; $texto = 'Entrada restrita a funcionários autorizados. Cada tentativa fica registrada.'; $trilha = 'Área restrita'; $tema = 'escuro';
include __DIR__ . '/../layout/cabecalho.php';
?>

<section class="secao contato" aria-label="Login">
    <div class="container painel-estreito">
        <?php include __DIR__ . '/../layout/mensagem.php'; ?>

        <?php if ($primeiroAcesso): ?>
            <h2 class="titulo-secao">Primeiro acesso</h2>
            <p>Nenhum administrador foi cadastrado ainda. Crie a primeira conta para liberar o painel. Esta tela deixa de existir depois disso.</p>
            <form class="formulario" method="POST" action="/los-pollos-tech/admin/primeiro-acesso">
                <?php include __DIR__ . '/../layout/csrf.php'; ?>
                <div class="campo">
                    <label for="nome">Nome</label>
                    <input id="nome" name="nome" type="text" required maxlength="100">
                </div>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" required maxlength="150">
                </div>
                <div class="campo">
                    <label for="senha">Senha (mínimo 8 caracteres)</label>
                    <input id="senha" name="senha" type="password" required minlength="8" autocomplete="new-password">
                </div>
                <button type="submit" class="botao botao-escuro">Criar administrador</button>
            </form>
        <?php else: ?>
            <form class="formulario" method="POST" action="/los-pollos-tech/admin/login">
                <?php include __DIR__ . '/../layout/csrf.php'; ?>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" required maxlength="150" autocomplete="username">
                </div>
                <div class="campo">
                    <label for="senha">Senha</label>
                    <input id="senha" name="senha" type="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="botao botao-escuro">Entrar</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
