<!DOCTYPE html>
<?php
session start();

session_unset();
//kosongin semua data di session 

session_destroy();
//hapus dan hilangin session 

header("location: login_form.php");
//arahin ke page login

exit();
?>