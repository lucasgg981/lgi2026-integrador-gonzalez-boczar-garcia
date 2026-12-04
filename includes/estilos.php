<?php $version_estilos = substr(hash_file('sha256', __DIR__ . '/../assets/styles.css'), 0, 12); ?>
    <link rel="stylesheet" href="<?= escapar(ruta_aplicacion('assets/styles.css')) ?>?v=<?= $version_estilos ?>">
