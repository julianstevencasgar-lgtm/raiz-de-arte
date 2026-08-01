<?php
$host="localhost";
$usuario="root";
$password="";
$bd="raiz";
//genera la coneccion 
$conn= new mysqli($host,$usuario,$password,$bd);
//verifica la conexion
if($conn->connect_error)
    {
       die("Error de conexion: ". $conn->connect_error);
   }
?> 
