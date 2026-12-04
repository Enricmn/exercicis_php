<?php
/**
 * Funcions propies del projecte.
 * Aquest fitxer NO escriu res a la pantalla.
 */

// act 10: desaClient() i llegeixClients() fan servir la classe Client
require_once 'Client.php';

/**
 * Recull un camp de text del formulari ja net d'espais.
 *
 * @param string $camp    Nom del camp (l'atribut name del formulari)
 * @param string $defecte Valor si el camp no ha arribat
 * @return string         El valor net
 */
function camp(string $camp, string $defecte = ''): string
{
    return trim($_POST[$camp] ?? $defecte);
}

/**
 * Converteix la clau de l'array en una etiqueta llegible.
 *
 * @param string $clau Clau de l'array ('cp', 'naixement'...)
 * @return string      Etiqueta per mostrar a la taula
 */
function etiqueta(string $clau): string
{
    $noms = [
        'nom'        => 'Nom',
        'cognoms'    => 'Cognoms',
        'naixement'  => 'Data de naixement',
        'telefon'    => 'Telefon',
        'correu'     => 'Correu',
        'usuari'     => "Nom d'usuari",
        'carrer'     => 'Carrer i numero',
        'poblacio'   => 'Poblacio',
        'cp'         => 'Codi postal',
        'tipus'      => 'Tipus de client',
        'origen'     => 'Com ens has conegut',
        'butlleti'   => 'Vol rebre ofertes',
        'condicions' => 'Accepta les condicions',
        'registre'   => 'Data de registre', // act 9 ampliacio
    ];

    // si la clau no hi es torno el nom amb majuscula i no peta
    return $noms[$clau] ?? ucfirst($clau);
}

/**
 * Comprova un usuari i una contrasenya contra la llista d'usuaris.
 *
 * @param string $usuari Nom d'usuari escrit al formulari
 * @param string $clau   Contrasenya escrita al formulari
 * @return array|null    Dades de l'usuari, o null si no són correctes
 */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    // el ? de ?array vol dir que pot tornar un array o null
    // sense el ? el return null donaria error fatal

    // si l'usuari no existeix a la llista fora
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    // password_verify compara la clau amb el hash, MAI comparar amb ===
    // password_verify sap treure el tros aleatori (salt) del hash
    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    return USUARIS[$usuari];
}

/**
 * El "porter": si no hi ha sessio envia al login i para la pagina.
 * Es fa servir a totes les pagines privades (ampliacio).
 *
 * @return void
 */
function nomesAmbSessio(): void
{
    if (!isset($_SESSION['usuari'])) {
        // em guardo on volia anar per tornar-lo alla despres del login
        // basename() per guardar nomes el nom del fitxer i no rutes rares
        $_SESSION['tornar_a'] = basename($_SERVER['PHP_SELF']);

        header('Location: ' . PAG_LOGIN);
        exit; // sense exit la pagina s'envia igual!! header() no para res
    }
}

/**
 * Torna un salut segons l'hora del dia (ampliacio).
 *
 * @param int|null $hora Hora (0-23). Si no se li passa agafa l'hora actual
 * @return string        Bon dia, bona tarda o bona nit
 */
function salutSegonsHora(?int $hora = null): string
{
    // si no em passen hora agafo la del servidor
    $hora = $hora ?? (int) date('G');

    if ($hora >= 6 && $hora < 14) {
        return 'Bon dia';
    } elseif ($hora >= 14 && $hora < 21) {
        return 'Bona tarda';
    }

    return 'Bona nit';
}


/* ================================================================
 * ACT 9 - Desar els clients en fitxers (CSV i JSON)
 * ================================================================ */

/* ---------- CSV ---------- */

/**
 * Afegeix un client al fitxer CSV.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientCsv(array $client): bool
{
    // si la carpeta dades no existeix la creo (si no -> Permission denied / failed to open stream)
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // ho miro ABANS d'obrir, pq fopen amb 'a' ja crea el fitxer
    $esNou = !file_exists(FITXER_CSV);

    // 'a' = afegir al final. Amb 'w' cada registre esborraria tots els anteriors!!
    $fitxer = fopen(FITXER_CSV, 'a');
    if ($fitxer === false) {
        return false;
    }

    // La fila de capçaleres nomes la primera vegada
    // les capçaleres surten soles de les claus de l'array
    if ($esNou) {
        fputcsv($fitxer, array_keys($client), ',', '"', '');
    }

    // act 10: amb PHP 8.4 cal passar el parametre escape (l'ultim, '') o surt un Deprecated
    // fputcsv i MAI implode(',', ...)
    // si una adreça porta una coma, fputcsv la posa entre cometes i no trenca el fitxer
    fputcsv($fitxer, array_values($client), ',', '"', '');
    fclose($fitxer);

    return true;
}

/**
 * Llegeix tots els clients del fitxer CSV.
 * Fa servir la primera linia del fitxer com a noms de les claus.
 *
 * @return array Array d'arrays associatius (buit si encara no hi ha fitxer)
 */
function llegeixClientsCsv(): array
{
    // el primer dia no hi ha fitxer: torno array buit i no peta res
    if (!file_exists(FITXER_CSV)) {
        return [];
    }

    $fitxer = fopen(FITXER_CSV, 'r');
    if ($fitxer === false) {
        return [];
    }

    // act 10: escape '' explicit, igual que a fputcsv (si no -> Deprecated a PHP 8.4)
    $capcaleres = fgetcsv($fitxer, null, ',', '"', '');   // la primera linia
    if ($capcaleres === false) {
        fclose($fitxer);
        return [];                    // fitxer buit
    }

    $clients = [];
    while (($fila = fgetcsv($fitxer, null, ',', '"', '')) !== false) {
        // una linia buida (p.ex. al final del fitxer) torna [null]
        // i si el nombre de columnes no quadra array_combine peta, me la salto
        if (count($fila) !== count($capcaleres)) {
            continue;
        }
        // array_combine: claus (capçaleres) + valors (fila) = array associatiu
        // el mateix tipus d'array que tenia al formulari
        $clients[] = array_combine($capcaleres, $fila);
    }

    fclose($fitxer);

    return $clients;
}

/* ---------- JSON ---------- */

/**
 * Llegeix tots els clients del fitxer JSON.
 *
 * @return array Array d'arrays associatius (buit si no hi ha fitxer o esta malmes)
 */
function llegeixClientsJson(): array
{
    if (!file_exists(FITXER_JSON)) {
        return [];
    }

    $text = file_get_contents(FITXER_JSON);

    // El true fa que torni arrays associatius i no objectes
    $clients = json_decode($text, true);

    // Si el fitxer esta malmes, json_decode torna null
    // (p.ex. si s'ha fet FILE_APPEND i queda [...][...] -> Syntax error)
    if (!is_array($clients)) {
        return [];
    }

    return $clients;
}

/**
 * Afegeix un client al fitxer JSON.
 * Amb JSON NO hi ha FILE_APPEND: el fitxer es UNA sola estructura [ ... ]
 * per tant cal llegir-ho tot, afegir-hi el client i reescriure-ho tot.
 *
 * @param array $client Array associatiu amb les dades del client
 * @return bool         true si s'ha pogut desar
 */
function desaClientJson(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // 1. llegir-ho tot
    $clients = llegeixClientsJson();

    // 2. afegir-hi el nou
    $clients[] = $client;

    // 3. reescriure-ho tot
    // JSON_PRETTY_PRINT -> salts de linia i sagnat (si no tot en una linia)
    // JSON_UNESCAPED_UNICODE -> els accents com a accents (si no Vallès es desa com Vallès)
    // JSON_UNESCAPED_SLASHES -> la data surt 29/11/2026 i no 29\/11\/2026 (aquesta l'he afegit jo)
    $text = json_encode($clients,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    // file_put_contents sense FILE_APPEND -> sobreescriu el fitxer sencer
    return file_put_contents(FITXER_JSON, $text) !== false;
}

/* ---------- Les dues que trien el format ---------- */
// processa.php i clients.php NOMES criden aquestes dues
// aixi no saben (ni els cal saber) si les dades van a CSV o a JSON

/**
 * Desa un client en el format triat a config.php (FORMAT_DADES).
 * ACT 10: rep un objecte Client, no un array qualsevol.
 * Es la frontera: l'objecte es converteix en array just abans d'anar al fitxer.
 *
 * @param Client $client L'objecte client a desar
 * @return bool          true si s'ha pogut desar
 */
function desaClient(Client $client): bool
{
    // L'objecte es converteix en array just abans d'anar al fitxer
    $dades = $client->toArray();

    if (FORMAT_DADES === 'json') {
        return desaClientJson($dades);
    }

    return desaClientCsv($dades);
}

/**
 * Llegeix tots els clients del format triat a config.php (FORMAT_DADES).
 * ACT 10: cada fila del fitxer es converteix en un objecte Client.
 *
 * @return Client[] Llista d'objectes Client
 */
function llegeixClients(): array
{
    if (FORMAT_DADES === 'json') {
        $files = llegeixClientsJson();
    } else {
        $files = llegeixClientsCsv();
    }

    $clients = [];
    foreach ($files as $fila) {
        // :: perque desDeArray() es static (es crida sobre la classe)
        $clients[] = Client::desDeArray($fila);
    }

    return $clients;
}

/* ---------- Ampliacions ---------- */

/**
 * Mira si un correu ja esta registrat (ampliacio).
 * Fa servir llegeixClients(), aixi funciona amb els dos formats.
 *
 * @param string $correu Correu a buscar
 * @return bool          true si ja hi es
 */
function correuJaExisteix(string $correu): bool
{
    foreach (llegeixClients() as $client) {
        // strtolower pq Aina@x.cat i aina@x.cat son el mateix correu
        // act 10: ara son objectes, el correu es llegeix amb el getter
        if (strtolower($client->getCorreu()) === strtolower($correu)) {
            return true;
        }
    }

    return false;
}

/**
 * Passa les dades d'un format a l'altre per no perdre-les (ampliacio).
 * Llegeix el format ORIGEN i el desa sencer al format desti.
 * El fitxer desti es sobreescriu (no s'afegeix, si no es duplicarien).
 *
 * @param string $desti 'csv' o 'json'
 * @return int          Quants clients s'han passat (-1 si hi ha error)
 */
function converteixDades(string $desti): int
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    if ($desti === 'json') {
        // de CSV a JSON: llegeixo el CSV i escric el JSON sencer d'un cop
        $clients = llegeixClientsCsv();
        $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return file_put_contents(FITXER_JSON, $text) !== false ? count($clients) : -1;
    }

    // de JSON a CSV: esborro el CSV vell i el torno a fer amb desaClientCsv()
    // (aixi la capçalera es posa sola amb el primer client)
    $clients = llegeixClientsJson();
    if (file_exists(FITXER_CSV)) {
        unlink(FITXER_CSV);
    }
    foreach ($clients as $client) {
        if (!desaClientCsv($client)) {
            return -1;
        }
    }

    return count($clients);
}
