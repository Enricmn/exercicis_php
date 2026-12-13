<?php
require_once 'config.php';
require_once 'funcions.php';

// productes inventats per a la pagina d'ofertes
$productes = [
    ['nom' => 'Samarreta oficial', 'preu' => 19.95],
    ['nom' => 'Tassa amb logo',    'preu' => 7.50],
    ['nom' => 'Gorra edicio limitada', 'preu' => 14.00],
];

$titolPagina = 'Ofertes';
require 'header.php';
?>

    <h2>Ofertes de la setmana</h2>

    <ul>
      <?php foreach ($productes as $p): ?>
        <li><?= htmlspecialchars($p['nom']) ?> - <?= number_format($p['preu'], 2, ',', '.') ?> &euro;</li>
      <?php endforeach; ?>
    </ul>

<?php
require 'footer.php';
