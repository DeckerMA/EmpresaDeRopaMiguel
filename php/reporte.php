<?php
require '../dompdf/vendor/autoload.php';
use Dompdf\Dompdf;

include("conector.php");

$sql = "Select * from productos";

$resultado = mysqli_query($con, $sql);

$html = '<h2 style="text-align:center; color:#17a2b8;">Reporte de Productos</h2>';
$html .= '<table border="1" cellspacing="0" cellpadding="8" style="width:100%; font-family:sans-serif;">
            <thead style="background-color:#e0f7fa;">
                <tr>
                    <th>ID</th>
                    <th>Nombrer</th>
                    <th>Precio</th>
                    <th>Descripcion</th>
                </tr>
            </thead>
            <tbody>';

while ($fila = mysqli_fetch_assoc($resultado)) {
    $html .= "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['precio']}</td>
                <td>{$fila['descripcion']}</td>
              </tr>";
}
$html .= '</tbody></table>';

// Generar el PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("reporte_Productos.pdf"); // Mostrar en el navegador
exit;
?>
