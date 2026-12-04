<?php
/**
 * Ampliacio: un client VIP es un Client amb descompte.
 * Hereta tot de Client (extends): getters, nomComplet(), inicials()...
 * Aquest fitxer NO escriu res a la pantalla.
 */
require_once 'Client.php';

class ClientVip extends Client
{
    /**
     * El descompte que tenen els clients VIP.
     *
     * @return int Percentatge de descompte
     */
    public function descompte(): int
    {
        return 15;
    }
}
