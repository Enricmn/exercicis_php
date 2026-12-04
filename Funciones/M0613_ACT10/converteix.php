<?php
// ampliacio: passar les dades de CSV a JSON i a l'inreves
// per no perdre els clients quan canvio FORMAT_DADES a config.php
session_start();

require_once 'config.php';
require_once 'funcions.php';

nomesAmbSessio();

$missatge = '';

// nomes per POST, que canvia fitxers (amb GET un enllaç ja ho faria)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $desti = $_POST['desti'] ?? '';

  if ($desti === 'csv' || $desti === 'json') {
    $quants = converteixDades($desti);
    $missatge = $quants >= 0
      ? "Fet: $quants clients passats a " . strtoupper($desti) . '.'
      : 'No s\'ha pogut fer la conversio.';
  }
}

$titolPagina = 'Convertir les dades';
require 'header.php';
?>

    <h2>Passar les dades d'un format a l'altre</h2>

    <p>Ara es treballa en <strong><?= strtoupper(FORMAT_DADES) ?></strong>.
       Clients al CSV: <strong><?= count(llegeixClientsCsv()) ?></strong> &middot;
       Clients al JSON: <strong><?= count(llegeixClientsJson()) ?></strong></p>

    <?php if ($missatge !== ''): ?>
      <div class="ok"><p><?= htmlspecialchars($missatge) ?></p></div>
    <?php endif; ?>

    <p>Atenció: el fitxer de destí es sobreescriu sencer.</p>

    <form action="converteix.php" method="post">
      <button type="submit" name="desti" value="json">CSV &rarr; JSON</button>
    </form>
    <br>
    <form action="converteix.php" method="post">
      <button type="submit" name="desti" value="csv">JSON &rarr; CSV</button>
    </form>

    <p><a href="clients.php">Tornar a la llista de clients</a></p>

<?php
require 'footer.php';
