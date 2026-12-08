<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php
$titulo = 'Usuários'; $texto = 'Pessoas com acesso ao painel administrativo.'; $trilha = 'Usuários'; $tema = 'escuro';
include __DIR__ . '/../../layout/cabecalho.php';
?>

<section class="secao painel" aria-label="Lista de usuários">
    <div class="container">
        <?php include __DIR__ . '/../menu.php'; ?>

        <div class="vitrine-acoes">
            <a class="botao botao-escuro" href="/los-pollos-tech/admin/usuarios/cadastrar">Cadastrar usuário</a>
        </div>

        <div class="tabela-rolagem">
            <table class="tabela">
                <thead>
                    <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Cadastrado em</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= (int) $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['nome']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($u['criado_em'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
