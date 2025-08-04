<?php
$host='localhost'; //servidor
$dbname=' formulario_practica_html'; //nombre database
$username='root'; //nombre usuario
$password='';//contraseña

try { //conexión base de datos
    $conn=new PDO("mysql:host=$host;dbname=$dbname,username=$username,password=$password");
    $conn -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $ID_USUARIO=$_POST['ID_USUARIO'];
    $NOMBRE=$_POST['NOMBRES_Y_APELLIDOS'];
    $TELEFONO=$_POST['NUMERO_TELEFONICO'];
    $DIRECCION=$_POST['DIRECCION'];
    $CONTRASEÑA=$_POST['cCONTRASEÑA'];
    $CORREO=$_POST['CORREO_ELECTRONICO'];
    $FECHA=$_POST['FECHA'];
    $HORA=$_POST['HORA'];
    $TIPODEUSUARIO=$_POST['TIPO_USUARIO'];
    //Sentencia Insert
   
   $sql = "INSERT INTO log_in (ID_USUARIO, NOMBRES_Y_APELLIDOS, NUMERO_TELEFONICO, DIRECCION, cCONTRASEÑA, CORREO_ELECTRONICO,FECHA, HORA,TIPO_USUARIO)
    VALUES (:ID_USUARIO, :NOMBRES_Y_APELLIDOS, :NUMERO_TELEFONICO, :DIRECCION, :cCONTRASEÑA, :CORREO_ELECTRONICO, :FECHA ,:HORA ,:TIPO_USUARIO)";

$stmt = $conn -> prepare ($sql)
$stmt -> bindparam(':ID_USUARIO',$ID_USUARIO);
$stmt -> bindparam(':NOMBRES_Y_APELLIDOS',$NOMBRE);
$stmt -> bindparam(':NUMERO_TELEFONICO',$TELEFONO);
$stmt -> bindparam(':DIRECCION',$DIRECCION);
$stmt -> bindparam(':cCONTRASEÑA',$CONTRASEÑA);
$stmt -> bindparam(':CORREO_ELECTRONICO',$CORREO);
$stmt -> bindparam(' :FECHA',$FECHA);
$stmt -> bindparam(':HORA',$HORA);
$stmt -> bindparam(':TIPO_USUARIO',$TIPODEUSUARIO);

if ($stmt -> execute()) {
    echo "Ha sido registrado con éxito" . htmlspecialchars($NOMBRE);
} else{
    echo "Error al registrarse";
}

} catch (PDOException $e) {
     echo "Error de conexión" .$e -> getmessage();
}


?>