<html>
<?php
    echo "<table width='500' border='1'>";
    echo "<tr>";
    echo "<th scope='col'>ID</th>";
    echo "<th scope='col'>NOMBRE</th>";
    echo "<th scope='col'>DESCRIPCION</th>";
    echo "<th scope='col'>PRECIO</th>";
    echo "</tr>";
	$sql="SELECT * FROM productos";	
	include "Conector.php"; 
	$result=mysqli_query( $con,$sql); 
	while ($row=@mysqli_fetch_array($result))
	{
		echo "<tr>";
		echo "<td>".$row[0]."</td>";
		echo "<td>".$row[1]."</td>";
		echo "<td>".$row[2]."</td>";
		echo "<td>".$row[3]."</td>";
		echo "<td><a href='formulario.php?cod=".$row[0].
    "&nom=". $row[1].
    "&desc=".$row[2].
    "&pre=".$row[3].
    "&tipo=2'>Actualizar</a></td>";
		echo"<td><a href='funciones.php? cod=".$row[0].
     "%&tipo=1'> Eliminar</a></td>";
		echo "</tr>";
	}
	include "desconectar.php";
echo "</table>";
?>
<a href="formulario.php">Nuevo Producto</a>
</html>

