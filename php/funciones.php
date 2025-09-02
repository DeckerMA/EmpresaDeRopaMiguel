<?php
include "Conector.php"; 
if(isset($_POST["Grabar"]))
{	
	$c=$_POST["txtCodigo"];
	$n=$_POST["txtnombre"];
	$a=$_POST["numpre"];
	$d=$_POST["txtdesc"];
	$sql = "INSERT INTO productos (nombre, precio, descripcion) VALUES ('$n', '$a', '$d')"; 
	$result = mysqli_query($con,$sql); 
	include "desconectar.php"; 
	print "Datos Grabados Correctamente";
}
if(isset($_GET['tipo'])){
	$codi=$_GET['cod'];
	$sql="DELETE FROM productos WHERE id='$codi'"; 
	$result=mysqli_query($con,$sql); 
	include "desconectar.php"; 
	print "Datos Eliminados Correctamente";
	}

if(isset($_POST["Actualizar"])){
	$c=$_POST["txtCodigo"];
	$n=$_POST["txtnombre"];
	$a=$_POST["numpre"];
	$d=$_POST["txtdesc"];
	$sql="UPDATE  productos SET  nombre ='$n',descripcion='$d',precio='$a' WHERE  id='$c'"; 
	$result=mysqli_query($con,$sql,); 
	include "desconectar.php"; 
	print "Datos Actualizados Correctamente";
	}
?>
<br>
<br>
<a href="Crud.php"><--Regresar</a>




