<?php
require_once "../admin/conexion.php";
$db = new Database();
$conn = $db->conectar();

$sql = "SELECT id_sucursal, nombre, direccion, telefono, imagen FROM sucursales";
$stmt = $conn->prepare($sql);
$stmt->execute();
$sucursales = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sucursales -panadería La Flor</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/sucursal.css">
    <link rel="stylesheet" href="../css/lista_sucursal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDNFHdtU0Bov2HtGblvV04W-WZ0RfRM9A0&callback=initMap" async defer></script>
</head>
<body>
    
    <!-- Encabezado -->
    <?php include_once("../admin/header.php"); ?>

    <section class="navegacion-blog">
        <span>Inicio > <strong>Sucursales</strong></span>
    </section>
    <section class="sucursales">
    <h2>NUESTRAS SUCURSALES</h2>
    <p>Visítanos en cualquiera de nuestras ubicaciones:</p>
    <div class="grid-sucursales">
    <?php foreach ($sucursales as $sucursal): ?>
        <div class="sucursal">
            <img src="../admin/<?php echo htmlspecialchars($sucursal['imagen']); ?>" alt="Sucursal <?php echo htmlspecialchars($sucursal['nombre']); ?>">
            <p><?php echo htmlspecialchars($sucursal['direccion']); ?></p>
        </div>
    <?php endforeach; ?>
</div>
</section>

<section class="mapa-sucursales">
    <h2>Ubicación de nuestras sucursales</h2>
    <div id="map" style="height: 500px; width: 100%;"></div> <!-- Este div contendrá el mapa -->
</section>

<script>
  function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
      zoom: 14,
      center: { lat: 20.64245824962171, lng: -100.99277755515345 }  // coordenadas de la ciudad 
    });

    var marker1 = new google.maps.Marker({
      position: { lat: 20.643795414322263, lng: -100.99456671956476 },
      map: map,
      title: 'Sucursal Miguel Hidalgo'
    });

    var marker2 = new google.maps.Marker({
      position: { lat: 20.643461492726466, lng: -100.9928132911315 },
      map: map,
      title: 'Sucursal David Guerrero'
    });

    
  }
</script>

    <!-- Pie de Página -->
   <?php include_once("../admin/footer.php"); ?>
   
<script src="../js/user.js" defer></script>
</body>
</html>