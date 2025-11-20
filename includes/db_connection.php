<?php

// ** 1. Variables de Conexión **
$servername = "sql100.infinityfree.com"; 
$username = "if0_40122384"; 
$password = "uvgcapibaya4321"; // ¡Reemplaza con tu contraseña real!
$dbname = "if0_40122384_thefacebook_db";

//variables de conexión local  
//$servername = "localhost";
//$username = "root"; 
//$password = "";     // Contraseña vacía por defecto
//$dbname = "thefacebook_db"; // Nombre de tu BD local

// ** 2. Crear Conexión usando MySQLi (Orientado a Objetos) **
$conn = new mysqli($servername, $username, $password, $dbname);

// ** 3. Verificar la Conexión **
// Si hay un error de conexión, la ejecución se detiene y muestra el mensaje.
if ($conn->connect_error) {
    die("Conexión a la base de datos fallida: " . $conn->connect_error);
}

// ** 4. Opcional pero recomendado: Establecer conjunto de caracteres **
// Esto asegura que caracteres especiales (ñ, tildes) se guarden correctamente.
$conn->set_charset("utf8mb4"); 

// Si no hay errores, la variable $conn contiene la conexión activa a la BD.
?>