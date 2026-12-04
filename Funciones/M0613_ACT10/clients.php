<?php
session_start(); // a TOTES les pagines que fan servir la sessio

require_once 'config.php';
require_once 'Client.php'; // act 10
require_once 'funcions.php';

// el porter de l'act 8 (esta a funcions.php)
// es el mateix que:
// if (!isset($_SESSION['usuari'])) {
//     header('Location: login.php');
//     exit;
// }
nomesAmbSessio();

// llegeixClients() i no llegeixClientsCsv(): funciona amb els dos formats sense tocar res
// act 10: ara torna una llista d'objectes Client
$clients = llegeixClients();
$total   = count($clients);

// ampliacio: cercador per poblacio (va per GET, aixi es pot copiar l'enllaç)
$cerca = trim($_GET['poblacio'] ?? '');

if ($cerca !== '') {
  $filtrats = [];
  foreach ($clients as $client) {
    // stripos -> busca sense mirar majuscules (gir = Girona)
    // act 10: getter en lloc de $client['poblacio']
    if (stripos($client->getPoblacio(), $cerca) !== false) {
      $filtrats[] = $client;
    }
  }
  $clients = $filtrats;
}

$titolPagina = 'Clients registrats';
require 'header.php';
?>

    <h2>Clients registrats</h2>

    <?php if ($total === 0): ?>
      <!-- si no hi ha cap client, missatge i enllaç, NO una taula buida -->
      <div class="ok">
        <p>Encara no s'ha registrat cap client.</p>
      </div>
      <a class="tornar" href="<?= PAG_FORMULARI ?>">Anar al formulari de registre</a>

    <?php else: ?>
      <p>Hi ha <strong><?= $total ?></strong> <?= $total === 1 ? 'client registrat' : 'clients registrats' ?>
         <small>(format: <?= strtoupper(FORMAT_DADES) ?>)</small></p>

      <!-- cercador per poblacio (ampliacio) -->
      <form class="cercador" action="clients.php" method="get">
        <label for="poblacio">Filtra per poblacio</label>
        <input type="text" id="poblacio" name="poblacio" value="<?= htmlspecialchars($cerca) ?>">
        <button type="submit">Cercar</button>
        <?php if ($cerca !== ''): ?>
          <a href="clients.php">Treure el filtre</a>
        <?php endif; ?>
      </form>

      <?php if (count($clients) === 0): ?>
        <p>Cap client de "<?= htmlspecialchars($cerca) ?>".</p>
      <?php else: ?>
        <!-- act 10: ja no es recorren les claus, es criden els metodes de l'objecte -->
        <!-- les capcaleres son text, i cada cel.la diu clarament que conte -->
        <table>
          <tr>
            <th>Inicials</th>
            <th>Nom complet</th>
            <th>Correu</th>
            <th>Poblacio</th>
          </tr>
          <?php foreach ($clients as $client): ?>
            <tr>
              <td><?= htmlspecialchars($client->inicials()) ?></td>
              <td><?= htmlspecialchars($client->nomComplet()) ?></td>
              <td>
                <?= htmlspecialchars($client->getCorreu()) ?>
                <?php if (!$client->correuValid()): ?>
                  <!-- ampliacio: marco els correus amb format incorrecte -->
                  <span class="avis">(correu no valid)</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($client->getPoblacio()) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php endif; ?>

      <!-- ampliacions -->
      <p>
        <a href="exporta.php">Descarregar els clients (JSON)</a>
        &middot; <a href="converteix.php">Passar les dades d'un format a l'altre</a>
      </p>
    <?php endif; ?>

<?php
require 'footer.php';
