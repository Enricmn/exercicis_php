<?php
/**
 * La classe Client de la botiga (act 10).
 * Aquest fitxer NO escriu res a la pantalla: nomes declara la classe.
 * Conveni: cada classe en un fitxer que es diu igual que ella (Client.php, amb C majuscula).
 */
class Client
{
    /** Domini de la botiga (ampliacio: constant de classe) */
    public const DOMINI_BOTIGA = 'jviladoms.cat';

    /** Quants clients s'han creat durant l'execucio de la pagina (ampliacio: comptador static) */
    private static int $creats = 0;

    /*
     * Pas 2 (versio llarga, com a Java), ja substituida per la del pas 4:
     *
     *   private string $nom;
     *   private string $cognoms;
     *   private string $correu;
     *
     *   public function __construct(string $nom, string $cognoms, string $correu)
     *   {
     *       $this->nom     = $nom;
     *       $this->cognoms = $cognoms;
     *       $this->correu  = $correu;
     *   }
     *
     * No es poden tenir les dues alhora: o declares les propietats a dalt
     * o les promociones als parametres (si no -> syntax error / Cannot redeclare).
     */

    /**
     * Crea un client. Promocio de propietats de PHP 8:
     * la visibilitat davant del parametre declara la propietat i hi assigna el valor.
     * Telefon i poblacio son opcionals (valor per defecte), per aixo van al final.
     *
     * @param string $nom      Nom (obligatori, no pot ser buit)
     * @param string $cognoms  Cognoms (obligatori)
     * @param string $correu   Correu (obligatori)
     * @param string $telefon  Telefon (opcional)
     * @param string $poblacio Poblacio (opcional)
     * @throws InvalidArgumentException Si el nom es buit (ampliacio)
     */
    public function __construct(
        private string $nom,
        private string $cognoms,
        private string $correu,
        private string $telefon  = '',
        private string $poblacio = ''
    ) {
        // ampliacio: el constructor es queixa si el nom es buit
        if (trim($this->nom) === '') {
            throw new InvalidArgumentException('El nom del client no pot ser buit.');
        }

        // ampliacio: comptador static -> es de la CLASSE, no de cada objecte
        self::$creats++;
    }

    /* ---------- Getters (part 3) ---------- */
    // les propietats son private: des de fora nomes es poden llegir amb aquests metodes

    /** @return string Nom */
    public function getNom(): string      { return $this->nom; }
    /** @return string Cognoms */
    public function getCognoms(): string  { return $this->cognoms; }
    /** @return string Correu */
    public function getCorreu(): string   { return $this->correu; }
    /** @return string Telefon (cadena buida si no n'ha deixat) */
    public function getTelefon(): string  { return $this->telefon; }
    /** @return string Poblacio (cadena buida si no n'ha deixat) */
    public function getPoblacio(): string { return $this->poblacio; }

    /* ---------- Metodes que fan coses (part 4) ---------- */

    /**
     * El nom i els cognoms, junts.
     *
     * @return string Nom complet
     */
    public function nomComplet(): string
    {
        return $this->nom . ' ' . $this->cognoms;
    }

    /**
     * Les inicials del nom i del primer cognom, en majuscula.
     * Amb mb_ perque els noms amb accent (Àlex, Èric) no es parteixin pel mig.
     *
     * @return string Dues inicials (p.ex. "AP")
     */
    public function inicials(): string
    {
        $i1 = mb_substr($this->nom, 0, 1);
        $i2 = mb_substr($this->cognoms, 0, 1);
        return mb_strtoupper($i1 . $i2);
    }

    /**
     * Diu si el client ha deixat telefon.
     *
     * @return bool true si el telefon no es buit
     */
    public function teTelefon(): bool
    {
        return $this->telefon !== '';
    }

    /* ---------- Entrar i sortir de l'objecte (part 5) ---------- */

    /**
     * Les dades del client en un array associatiu.
     * Es el que es desa al fitxer: les claus seran les columnes.
     *
     * @return array Array amb nom, cognoms, correu, telefon i poblacio
     */
    public function toArray(): array
    {
        return [
            'nom'      => $this->nom,
            'cognoms'  => $this->cognoms,
            'correu'   => $this->correu,
            'telefon'  => $this->telefon,
            'poblacio' => $this->poblacio,
        ];
    }

    /**
     * Fabrica un Client a partir d'una fila del fitxer.
     * Es static perque es crida sobre la CLASSE (Client::desDeArray()):
     * encara no hi ha cap objecte, justament serveix per crear-ne un.
     * El ?? posa cadena buida si al fitxer li falta alguna columna.
     *
     * @param array $dades Array associatiu (una fila del CSV o del JSON)
     * @return self        Un objecte Client nou
     */
    public static function desDeArray(array $dades): self
    {
        return new self(
            $dades['nom']      ?? '',
            $dades['cognoms']  ?? '',
            $dades['correu']   ?? '',
            $dades['telefon']  ?? '',
            $dades['poblacio'] ?? ''
        );
    }

    /* ---------- Ampliacions ---------- */

    /**
     * Comprova si el correu te un format valid.
     *
     * @return bool true si el format es correcte
     */
    public function correuValid(): bool
    {
        return filter_var($this->correu, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Diu si el correu del client es del domini de la botiga.
     *
     * @return bool true si acaba en @DOMINI_BOTIGA
     */
    public function esDelDomini(): bool
    {
        $final = '@' . self::DOMINI_BOTIGA;
        return str_ends_with(mb_strtolower($this->correu), $final);
    }

    /**
     * Quants clients s'han creat durant l'execucio de la pagina.
     *
     * @return int Nombre d'objectes Client (i fills) creats
     */
    public static function quantsCreats(): int
    {
        return self::$creats;
    }
}
