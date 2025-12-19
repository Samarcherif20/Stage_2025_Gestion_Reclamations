<?php
session_start();

if (isset($_SESSION['isAdmin'])) {
    $isAdmin = $_SESSION['isAdmin'];
} else {
    $isAdmin = false;
}

session_destroy(); 

if ($isAdmin) {
    header("Location: ../Frontend/pages/loginAdmin.php"); // Redirection a la page  adminlogin 
} else {
    header("Location: ../Frontend/pages/loginEmploye.php"); // Redirection a la page  employeelogin
}

exit();
?>
