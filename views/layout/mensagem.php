<?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="aviso aviso-<?= $_SESSION['mensagem']['tipo'] === 'ok' ? 'ok' : 'erro' ?>" role="status">
        <p><?= htmlspecialchars($_SESSION['mensagem']['texto']) ?></p>
    </div>
    <?php unset($_SESSION['mensagem']); ?>
<?php endif; ?>
<?php if (!empty($erro)): ?>
    <div class="aviso aviso-erro" role="alert">
        <p><?= htmlspecialchars($erro) ?></p>
    </div>
<?php endif; ?>
