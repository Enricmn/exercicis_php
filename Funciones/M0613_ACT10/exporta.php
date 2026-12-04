<?php
// ampliacio: envia tots els clients al navegador com un fitxer per baixar
// NO inclou header.php ni footer.php: no envia una pagina, envia un fitxer
session_start();

require_once 'config.php';
require_once 'Client.php'; // act 10
require_once 'funcions.php';

// tambe privada, les dades dels clients no les ha de poder baixar qualsevol
nomesAmbSessio();

// act 10: llegeixClients() torna objectes amb propietats private,
// i json_encode() d'un objecte aixi dona {}. Els torno a passar a array amb toArray()
$files = [];
foreach (llegeixClients() as $client) {
    $files[] = $client->toArray();
}
$json = json_encode($files,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

// les capçaleres abans de cap echo, si no -> headers already sent
header('Content-Type: application/json; charset=utf-8');
// attachment -> el navegador el baixa en lloc d'ensenyar-lo
header('Content-Disposition: attachment; filename="clients.json"');

echo $json;
