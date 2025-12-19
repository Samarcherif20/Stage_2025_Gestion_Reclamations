<?php

class Reclamation {
    private $idR;
    private $objet;
    private $description;
    private $priorite;
    private $date;
    private $date_modification;
    private $auteur;
    private $etat;
<<<<<<< HEAD
    private $num_suivi;
=======
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014

    public function __construct($objet = "", $description = "", $priorite = "", $date = null, $date_modification = null, $auteur = null, $etat = "") {
        $this->objet = $objet;
        $this->description = $description;
        $this->priorite = $priorite;
        $this->date = $date;
        $this->date_modification = $date_modification;
        $this->auteur = $auteur;
        $this->etat = $etat;
    }

    public function getIdR(): ?int {
        return $this->idR; 
    }
    public function setIdR(int $idR): void { 
        $this->idR = $idR; 
    }

    public function getObjet(): string {
        return $this->objet; 
    }
    public function setObjet(string $objet): void {
        $this->objet = $objet; 
    }

    public function getDescription(): string { 
        return $this->description; 
    }
    public function setDescription(string $description): void { 
        $this->description = $description; 
    }

    public function getPriorite(): string { 
        return $this->priorite; 
    }
    public function setPriorite(string $priorite): void { 
        $this->priorite = $priorite; 
    }

    public function getDateCreation(): ?string { 
        return $this->date; 
    }
    public function setDateCreation(?string $date): void {
        $this->date = $date; 
    }

    public function getDateModification(): ?string {
        return $this->date_modification;
    }
    public function setDateModification(?string $date_modification): void {
        $this->date_modification = $date_modification;
    }

    public function getAuteur(): ?string {
        return $this->auteur; 
    }
    public function setAuteur(?string $auteur): void { 
        $this->auteur = $auteur; 
    }

    public function getEtat(): string { 
        return $this->etat; 
    }
    public function setEtat(string $etat): void { 
        $this->etat = $etat; 
    }
<<<<<<< HEAD
    public function getNumSuivi() {
         return $this->num_suivi; 
        }
    public function setNumSuivi($num_suivi) {
        $this->num_suivi = $num_suivi; 
    }
=======
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
}
?>