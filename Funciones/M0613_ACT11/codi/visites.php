<?php
session_start();
date_default_timezone_set('Europe/Madrid');

const FITXER_VISITES = 'visites.csv';

// si no hi ha ningu a la sessio poso anonim
$usuari = $_SESSION['usuari'] ?? 'anònim';

// mode 'a' per afegir una linia al final sense esborrar les altres
$f = fopen(FITXER_VISITES, 'a');
fputcsv($f, [date('d/m/Y'), date('H:i:s'), $usuari], ',', '"', '\\');
fclose($f);

// llegeixo totes les visites
$visites = [];
if (file_exists(FITXER_VISITES)) {
    $f = fopen(FITXER_VISITES, 'r');
    while (($fila = fgetcsv($f, null, ',', '"', '\\')) !== false) {
        $visites[] = $fila;
    }
    fclose($f);
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <title>Visites</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 520px; margin: 2rem auto; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: .4rem .6rem; text-align: left; }
    th { background: #2E7D6B; color: white; }
  </style>
</head>
<body>
  <h1>Visites</h1>
  <p>Total: <?= count($visites) ?></p>

  <table>
    <tr><th>Data</th><th>Hora</th><th>Usuari</th></tr>
    <?php foreach ($visites as $v): ?>
      <tr>
        <td><?= htmlspecialchars($v[0]) ?></td>
        <td><?= htmlspecialchars($v[1]) ?></td>
        <td><?= htmlspecialchars($v[2]) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
