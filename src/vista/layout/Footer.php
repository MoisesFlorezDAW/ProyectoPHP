<?php
defined('RUTABASE') or exit('Acceso no permitido');
?>
    </main>

    <footer class="pie-principal">
        <p>&copy; <?= date('Y') ?> CYBEX · Sistema de Gestión de Auditorías y Vulnerabilidades</p>
    </footer>

    <?php foreach ($jsExtra ?? [] as $scriptJs): ?>
        <script src="<?= e($scriptJs) ?>"></script>
    <?php endforeach; ?>
</body>
</html>