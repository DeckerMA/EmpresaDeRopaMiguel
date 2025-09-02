<?php
$cod = "";
$nom = "";
$pre = "";
$desc = "";

if (isset($_GET["tipo"])) {
    $cod  = $_GET["cod"];
    $nom  = $_GET["nom"];
    $desc = $_GET["desc"];
    $pre  = $_GET["pre"];
}
?>
<p>MANTENIMIENTO DE PRODUCTOS</p>

<form action="funciones.php" method="POST">
<table>
  <tr>
    <td>CODIGO</td>
    <td><input name="txtCodigo" type="text" size="10" value="<?php echo $cod; ?>"/></td>
  </tr>
  <tr>
    <td>NOMBRE</td>
    <td><input name="txtnombre" type="text" size="30" value="<?php echo $nom; ?>"/></td>
  </tr>
  <tr>
    <td>DESCRIPCION</td>
    <td><input name="txtdesc" type="text" size="40" value="<?php echo $desc; ?>"/></td>
  </tr>
  <tr>
    <td>PRECIO</td>
    <td><input name="numpre" type="number" size="30" value="<?php echo $pre; ?>"/></td>
  </tr>
  <tr>
    <td colspan="2">
      <input type="submit" value="Grabar" name="Grabar"/>
      <a href="Crud.php"><button type="button">Listar</button></a>
      <input type="submit" value="Actualizar" name="Actualizar"/>
    </td>
  </tr>
</table>
</form>
