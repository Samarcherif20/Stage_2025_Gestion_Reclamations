<?php
class Avis {
    private $idA;
    private $idE;
    private $avis;
    private $date_avis;

    public function __construct($idE="", $avis="", $date_avis="") {
        $this->idE = $idE;
        $this->avis = $avis;
        $this->date_avis = $date_avis;
    }

    public function getIdA() {
        return $this->idA;
    }

    public function setIdA($idA) {
        $this->idA = $idA;
    }

    public function getIdE() {
        return $this->idE;
    }

    public function setIdE($idE) {
        $this->idE = $idE;
    }

    public function getAvis() {
        return $this->avis;
    }

    public function setAvis($avis) {
        $this->avis = $avis;
    }

    public function getDateAvis() {
        return $this->date_avis;
    }

    public function setDateAvis($date_avis) {
        $this->date_avis = $date_avis;
    }
}
?>
