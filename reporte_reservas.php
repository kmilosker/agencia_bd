<?php
require_once 'conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GlobalHorizon - Reportes Relacionales</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .box { max-width: 900px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { color: #1a365d; border-bottom: 2px solid #edf2f7; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #2b6cb0; color: white; }
    </style>
</head>
<body>
<div class="box">
    <h2>Control General: Listado de Reservas (10 Registros)</h2>
    <table>
        <tr><th>ID Reserva</th><th>ID Cliente</th><th>Fecha</th><th>ID Vuelo</th><th>ID Hotel</th></tr>
        <?php
        $stmt = $pdo->query("SELECT * FROM RESERVA");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['id_reserva']}</td><td>{$row['id_cliente']}</td><td>{$row['fecha_reserva']}</td><td>{$row['id_vuelo']}</td><td>{$row['id_hotel']}</td></tr>";
        }
        ?>
    </table>

    <h2>Consulta Compleja: Hoteles con más de 2 Reservas Asignadas</h2>
    <table>
        <tr><th>Nombre del Hotel</th><th>Ubicación</th><th>Total Reservas</th><th>Tarifa Base</th></tr>
        <?php
        $sql = "SELECT h.nombre, h.ubicacion, COUNT(r.id_reserva) AS total_reservas, h.tarifa_noche 
                FROM HOTEL h 
                INNER JOIN RESERVA r ON h.id_hotel = r.id_hotel 
                GROUP BY h.id_hotel, h.nombre, h.ubicacion, h.tarifa_noche 
                HAVING COUNT(r.id_reserva) > 2";

        $stmtAvanzado = $pdo->query($sql);
        while ($res = $stmtAvanzado->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td><strong>{$res['nombre']}</strong></td><td>{$res['ubicacion']}</td><td style='color:orange; font-weight:bold;'>{$res['total_reservas']}</td><td>\${{$res['tarifa_noche']}} USD</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>