<?php
class Employe {
    private $idE;
    private $nom;
    private $prenom;
    private $telephone;
    private $email;
    private $date_affectation;
    private $fonction;
    private $mot_de_passe;

    public function __construct($nom="", $prenom="", $telephone="", $email="", $date_affectation="" ,$fonction="",$mot_de_passe=""){
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->date_affectation;
        $this->fonction =$fonction;
        $this->mot_de_passe;
    }

    public function getIdE() {
        return $this->idE;
    }

    public function setIdE($idE) {
        $this->idE = $idE;
    }

    public function getNom() {
        return $this->nom;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function getPrenom() {
        return $this->prenom;
    }

    public function setPrenom($prenom) {
        $this->prenom = $prenom;
    }

    public function getTelephone() {
        return $this->telephone;
    }

    public function setTelephone($telephone) {
        $this->telephone = $telephone;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getDateAffectation() {
        return $this->date_affectation;
    }

    public function setDateAffectation($date_affectation){
        $this->date_affectation =$date_affectation;
    }

    public function getFonction() {
        return $this->fonction;
    }

    public function setFonction($fonction) {
        $this->fonction = $fonction;
    }

    public function getmotDePasse(){
        return $this->mot_de_passe;
    }

    public function setMotDePasse($mot_de_passe){
        $this->mot_de_passe=$mot_de_passe;
    }
}
?>
