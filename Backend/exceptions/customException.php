<?php
class CustomException extends Exception {
    public function errorMessage() {
        return 'Une erreur s\'est produite dans le fichier ' . $this->getFile() . ' à la ligne ' . $this->getLine() . ': ' . $this->getMessage();
    }
}
?>
