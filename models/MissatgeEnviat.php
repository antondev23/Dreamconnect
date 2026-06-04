<?php
class MissatgeEnviat {
    public $tipus;
    public $autor;
    public $dades;
    public $temps;

    function __construct($tipus, $autor, $dades, $temps) {
        $this->tipus = $tipus;
        $this->autor = $autor;
        $this->dades = $dades;
        $this->temps = $temps;
    }
}