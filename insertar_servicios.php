<?php
require_once 'conexion.php';
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formulario'])) {
    try {
        if ($_POST['formulario'] === 'vuelo') {
            $origen = htmlspecialchars(trim($_POST['origen']));
            $destino = htmlspecialchars(trim($_POST['destino']));
            $fecha = $_POST['fecha'];
            $plazas = intval($_POST['plazas']);
            $precio = floatval($_POST['precio']);

            $stmt = $pdo->prepare("INSERT INTO VUELO (origen, destino, fecha, plazas_disponibles, precio) VALUES (:origen, :destino, :fecha, :plazas, :precio)");
            $stmt->bindParam(':origen', $origen);
            $stmt->bindParam(':destino', $destino);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':plazas', $plazas);
            $stmt->bindParam(':precio', $precio);
            $stmt->execute();
            $mensaje = "<p class='success'>¡Vuelo registrado exitosamente!</p>";
        } 
        
        if ($_POST['formulario'] === 'hotel') {
            $nombre = htmlspecialchars(trim($_POST['nombre']));
            $ubicacion = htmlspecialchars(trim($_POST['ubicacion']));
            $habitaciones = intval($_POST['habitaciones']);
            $tarifa = floatval($_POST['tarifa']);

            $stmt = $pdo->prepare("INSERT INTO HOTEL (nombre, ubicacion, habitaciones_disponibles, tarifa_noche) VALUES (:nombre, :ubicacion, :habitaciones, :tarifa)");
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':ubicacion', $ubicacion);
            $stmt->bindParam(':habitaciones', $habitaciones);
            $stmt->bindParam(':tarifa', $tarifa);
            $stmt->execute();
            $mensaje = "<p class='success'>¡Hotel registrado exitosamente!</p>";
        }
    } catch (PDOException $e) {
        $mensaje = "<p class='error'>Error: " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GlobalHorizon - Registro de Servicios</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 20px; }
        .wrapper { max-width: 1000px; margin: 0 auto; }
        h1 { color: #1a365d; text-align: center; }
        .grid-forms { display: flex; gap: 30px; margin-bottom: 30px; }
        .card-form { flex: 1; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { color: #2c5282; border-bottom: 2px solid #edf2f7; padding-bottom: 8px; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #4a5568; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #3182ce; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #2b6cb0; }
        .success { background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 5px; text-align: center; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #2c5282; color: white; }
    </style>
</head>
<body>
<div class="wrapper">
    <h1>Administración de Servicios Turísticos</h1>
    <?php echo $mensaje; ?>
    <div class="grid-forms">
        <div class="card-form">
            <h2>Ingresar Nuevo Vuelo</h2>
            <form id="formVuelo" action="insertar_servicios.php" method="POST" onsubmit="return validarVuelo()">
                <input type="hidden" name="formulario" value="vuelo">
                <div class="form-group"><label>Origen:</label><input type="text" id="origen" name="origen"></div>
                <div class="form-group"><label>Destino:</label><input type="text" id="destino" name="destino"></div>
                <div class="form-group"><label>Fecha:</label><input type="date" id="fecha_v" name="fecha"></div>
                <div class="form-group"><label>Plazas:</label><input type="number" id="plazas" name="plazas"></div>
                <div class="form-group"><label>Precio:</label><input type="number" step="0.01" id="precio" name="precio"></div>
                <button type="submit" class="btn">Guardar Vuelo</button>
            </form>
        </div>
        <div class="card-form">
            <h2>Ingresar Nuevo Hotel</h2>
            <form id="formHotel" action="insertar_servicios.php" method="POST" onsubmit="return validarHotel()">
                <input type="hidden" name="formulario" value="hotel">
                <div class="form-group"><label>Nombre:</label><input type="text" id="nombre_h" name="nombre"></div>
                <div class="form-group"><label>Ubicación:</label><input type="text" id="ubicacion" name="ubicacion"></div>
                <div class="form-group"><label>Habitaciones:</label><input type="number" id="habitaciones" name="habitaciones"></div>
                <div class="form-group"><label>Tarifa:</label><input type="number" step="0.01" id="tarifa" name="tarifa"></div>
                <button type="submit" class="btn">Guardar Hotel</button>
            </form>
        </div>
    </div>
    <h2>Vuelos Registrados</h2>
    <table>
        <tr><th>ID</th><th>Origen</th><th>Destino</th><th>Fecha</th><th>Plazas</th><th>Precio</th></tr>
        <?php
        $vuelos = $pdo->query("SELECT * FROM VUELO")->fetchAll(PDO::FETCH_ASSOC);
        foreach($vuelos as $v) { echo "<tr><td>{$v['id_vuelo']}</td><td>{$v['origen']}</td><td>{$v['destino']}</td><td>{$v['fecha']}</td><td>{$v['plazas_disponibles']}</td><td>\${{$v['precio']}}</td></tr>"; }
        ?>
    </table>
</div>
<script>
function validarVuelo() {
    if(!document.getElementById('origen').value || !document.getElementById('destino').value || !document.getElementById('fecha_v').value) { alert("Campos obligatorios vacíos"); return false; }
    return true;
}
function validarHotel() {
    if(!document.getElementById('nombre_h').value || !document.getElementById('ubicacion').value) { alert("Campos obligatorios vacíos"); return false; }
    return true;
}
</script>
</body>
</html>