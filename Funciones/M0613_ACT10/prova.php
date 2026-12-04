<?php
// prova.php: eina de treball per provar la classe mentre la faig.
// No forma part del projecte (no fa servir header/footer ni sessio).
require_once 'Client.php';
require_once 'ClientVip.php';

echo '<pre>';

// ---------- Part 2, pas 3: el primer objecte ----------
echo "== Part 2: var_dump d'un objecte ==\n";
$enric = new Client('Enric', 'Puto Amo', 'enric@jviladoms.cat', '600111222', 'Vilafranca del Penedès');
var_dump($enric);

// new Client('Enric') -> ArgumentCountError: Too few arguments
// el poso dins d'un try perque la pagina continui i es vegi l'error
echo "\n== new Client('Enric') sense els altres arguments ==\n";
try {
    $mig = new Client('Enric');
} catch (ArgumentCountError $e) {
    echo get_class($e) . ': ' . $e->getMessage() . "\n";
}

// ---------- Part 2, pas 4: sense telefon ni poblacio ----------
echo "\n== Part 2 (pas 4): client sense telefon ni poblacio ==\n";
$victor = new Client('Victor', 'Reig Nomeacuerdo', 'victor@jviladoms.cat');
var_dump($victor);

// ---------- Part 3: getters ----------
echo "\n== Part 3: accedir a una propietat private ==\n";
try {
    echo $enric->nom;
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}

echo "\n== Part 3: getters ==\n";
echo $enric->getNom() . ' / ' . $enric->getCorreu() . "\n";

// ---------- Part 4: metodes que fan coses ----------
echo "\n== Part 4: nomComplet(), inicials(), teTelefon() ==\n";
echo $enric->nomComplet() . "\n";     // Enric Puto Amo
echo $enric->inicials() . "\n";       // EP
var_dump($enric->teTelefon());        // bool(true)
var_dump($victor->teTelefon());       // bool(false), no ha deixat telefon

// ---------- Part 5: toArray() i desDeArray() ----------
echo "\n== Part 5: toArray() ==\n";
print_r($enric->toArray());

echo "\n== Part 5: desDeArray() (static, amb ::) ==\n";
// una fila com les del CSV, sense telefon (el ?? hi posa '')
$fila = ['nom' => 'Pau', 'cognoms' => 'Medina Vázquez',
         'correu' => 'pau@jviladoms.cat', 'poblacio' => 'Lleida'];
$pau = Client::desDeArray($fila);
echo $pau->nomComplet() . ' (' . $pau->inicials() . ')' . "\n";   // Pau Medina Vázquez (PM)

// ---------- Ampliacions ----------
echo "\n== Ampliacio: correuValid() ==\n";
$malament = new Client('Enric', 'Puto Amo', 'enric-arroba-gmail.com');
echo $enric->getCorreu() . ' -> ';     var_dump($enric->correuValid());
echo $malament->getCorreu() . ' -> ';  var_dump($malament->correuValid());

echo "\n== Ampliacio: ClientVip extends Client ==\n";
$vip = new ClientVip('Pau', 'Medina Vázquez', 'pau@jviladoms.cat');
echo $vip->nomComplet() . ' te un ' . $vip->descompte() . "% de descompte\n";
var_dump($vip instanceof Client);   // true: un VIP tambe es un Client

echo "\n== Ampliacio: constant de classe DOMINI_BOTIGA = " . Client::DOMINI_BOTIGA . " ==\n";
$gmail = new Client('Enric', 'Puto Amo', 'Enric@GMAIL.com');
echo $enric->getCorreu() . ' -> ';  var_dump($enric->esDelDomini());
echo $gmail->getCorreu() . ' -> ';  var_dump($gmail->esDelDomini());

echo "\n== Ampliacio: el constructor es queixa si el nom es buit ==\n";
try {
    $buit = new Client('', 'Reig Nomeacuerdo', 'victor@jviladoms.cat');
} catch (InvalidArgumentException $e) {
    echo get_class($e) . ': ' . $e->getMessage() . "\n";
}

echo "\n== Ampliacio: comptador static ==\n";
echo 'Clients creats en aquesta pagina: ' . Client::quantsCreats() . "\n";

echo '</pre>';
