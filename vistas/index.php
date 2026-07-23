<?php
require_once "../admin/conexion.php";
$db = new Database();
$conn = $db->conectar();
$sql = "SELECT id_producto, nombre, descripcion, precio, imagen FROM productos LIMIT 3";
$stmt = $conn->prepare($sql);
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$idCategoriaPasteles = 7;
$sql = "SELECT id_producto, nombre, descripcion, precio, imagen 
        FROM productos 
        WHERE id_categoria = ? 
        LIMIT 6";
$stmt = $conn->prepare($sql);
$stmt->execute([$idCategoriaPasteles]);
$pasteles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>panaderia la flor</title>
</head>
<body>
    
 
    <?php include_once("../admin/header.php"); ?>

    <!-- Banner Principal -->
    <section class="banner">
        <div class="container">
            <img src="../images/Img_principal.jpeg" class="header_img">
            <p>Descubre nuestra selección de panes y pasteles elaborados con ingredientes de la más alta calidad.</p>
        </div>
    </section>
    <section class="productos">
    <div class="container">
        <h2>Productos Destacados</h2>
        <div class="grid">
            <?php foreach ($productos as $producto): ?>
            <div class="producto">
                <img src="../admin/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                <h3><a href="productos.php" class="producto-link"><?php echo htmlspecialchars($producto['nombre']); ?></a></h3>
                <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                <div class="precio-boton">
                    <span class="precio">$ <?php echo number_format($producto['precio'], 2); ?></span>
                    <a href="productos.php" class="comprar-link">
                        <div class="comprar-boton">
                            <span>Comprar</span>
                            <lord-icon src="https://cdn.lordicon.com/rhmhivzj.json" trigger="hover" style="width:30px;height:30px"></lord-icon>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
        <div class="contenedor-boton-ordenar">
            <a href="productos.php" class="btn-ordenar">
                Ordenar en Línea 
            <lord-icon
                src="https://cdn.lordicon.com/mdmniuqr.json"
                trigger="morph"
                state="morph-card-cash-1"
                colors="primary:#2516c7"
                style="width:30px;height:30px">
            </lord-icon>
        </a>
    </div>
    </section>
    <section class="historia">
        <div class="historia-contenedor">
            <div class="historia-texto">
                <h2>Desde 1951 endulzamos tus momentos más especiales</h2>
                <p>
                    Nuestra pasión por la panadería nos ha llevado a ofrecer productos con 
                    ingredientes de alta calidad y recetas tradicionales. Desde hace más de 70 años, 
                    hemos sido parte de la mesa de muchas familias, brindando pan, pasteles y repostería 
                    con el auténtico sabor casero.
                </p>
                <p>
                    Nos enorgullece innovar sin perder la esencia de nuestras raíces, manteniendo 
                    el compromiso con la excelencia en cada producto.
                </p>
                <div class="historia-gif">
                    <img src="../images/pan.gif" alt="Animación Panadería">
                </div>
            </div>
            <div class="historia-imagen">
                <img src="../images/footer.jpg" alt="Panadería La Flor">
            </div>
        </div>
    </section>
    <section class="mas-buscados">
        <div class="container">
            <div class="mas-buscados-contenido">
                <div class="mas-buscados-texto">
                    <h2>LOS MÁS BUSCADOS</h2>
                        <p>Eleva tu día con el pan y pasteles favoritos de nuestros invitados.</p>
                    <a href="productos.php" class="btn-tienda">VISITAR TIENDA
                        <lord-icon
                            src="https://cdn.lordicon.com/mqdkoaef.json"
                            trigger="hover"
                            colors="primary:#e83a30"
                            style="width:50px;height:50px">
                        </lord-icon>
                    </a>
                </div>
                <div class="grid">
                    <?php foreach ($pasteles as $producto): ?>
                        <div class="producto">
                            <img src="../admin/<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <h3><a href="productos.php?categoria=<?php echo $idCategoriaPasteles; ?>" class="producto-link"><?php echo htmlspecialchars($producto['nombre']); ?></a></h3>
                            <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            <div class="precio-boton">
                                <span class="precio">$ <?php echo number_format($producto['precio'], 2); ?></span>
                                <a href="productos.php?categoria=<?php echo $idCategoriaPasteles; ?>" class="comprar-link">
                                    <div class="comprar-boton">
                                        <span>Comprar</span>
                                        <lord-icon src="https://cdn.lordicon.com/rhmhivzj.json" trigger="hover" style="width:30px;height:30px"></lord-icon>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="blog-seccion">
    <h2>NUESTROS ARTÍCULOS DEL MES</h2>
    <div class="blog-container">
        <div class="blog-articulo">
            <img src="../images/masa-madre.jpg" alt="Pan de masa madre">
            <div class="blog-info">
                <span class="categoria">DELICIAS</span>
                <h3>LO QUE DEBES SABER DE LA MASA MADRE</h3>
                <span class="fecha">20 / 11 / 2024</span>
                <p>La masa madre tiene un proceso de elaboración artesanal y natural que data de muchos años atrás. Da clic y descubre más sobre su origen.</p>
                <a href="blog.php" class="leer-mas">Leer más</a>
            </div>
        </div>
        <div class="blog-articulo">
            <img src="../images/panes/yoyo.jpeg" alt="Postres saludables">
            <div class="blog-info">
                <span class="categoria">TIPS</span>
                <h3>POSTRES SALUDABLES Y DELICIOSOS DE PANADERÍA LA FLOR</h3>
                <span class="fecha">10 / 06 / 2024</span>
                <p>Si uno de tus propósitos fue comer mucho más sano este 2024, tenemos los postres perfectos para ti. ¡Saludables y deliciosos!</p>
                <a href="blog.php" class="leer-mas">Leer más</a>
            </div>
        </div>
        <div class="blog-articulo">
            <img src="../images/panes/raton.jpeg" alt="Postre Ratón">
            <div class="blog-info">
                <span class="categoria">DULCES FAVORITOS</span>
                <h3>EL RATÓN: EL POSTRE MÁS DIVERTIDO Y DELICIOSO</h3>
                <span class="fecha">15 / 03 / 2024</span>
                <p>Con su forma única y su irresistible combinación de pan suave y cobertura de chocolate, el postre "Ratón" es una de las delicias más queridas de nuestra panadería.</p>
                <a href="blog.php" class="leer-mas">Leer más</a>
            </div>
        </div>
    </div>
    <div class="blog-boton">
        <a href="blog.php" class="btn-articulos">TODOS LOS ARTÍCULOS</a>
    </div>
    </section>
    
    <section class="opiniones">
    <h2>OPINIONES</h2>
    <div class="testimonial-slider">
        <div class="testimonial">
            <h3>Maribel Arcos</h3>
            <p>Yo amo todos los productos de El Globo, son mis favoritos. El sabor es lo que distingue desde tantos años en mi mesa.</p>
            <p class="testimonial-username">@Yubi Mar</p>
        </div>
        <div class="testimonial">
            <h3>Viridiana García</h3>
            <p>Amo el pastel Otelo, de mis favoritos por siempreee 😍🤣</p>
            <p class="testimonial-username">@liz_et17</p>
        </div>
        <div class="testimonial">
            <h3>Ángel Rojas</h3>
            <p>Les recomiendo el pastel de carajillo de Panadería La Flor, está deli 😍</p>
            <p class="testimonial-username">@aromqz</p>
        </div>
        <div class="testimonial">
            <h3>Fernanda López</h3>
            <p>Me encantan los postres de esta panadería, siempre frescos y deliciosos. 💖</p>
            <p class="testimonial-username">@ferlopez</p>
        </div>
    </div>
    </section>


    <section class="galeria-redes">
    <h2>#ELEVATUDÍA</h2>
    <p>Síguenos en redes sociales y sé parte de nuestra comunidad</p>
    <div class="galeria-container">
        <div class="imagen">
            <img src="../images/panes/bombin.jpeg" alt="Pastel especial">
        </div>
        <div class="imagen">
            <img src="../images/panes/comadre.jpeg" alt="Postre decorado">
        </div>
        <div class="imagen">
            <img src="../images/panes/donas-chocolate.jpeg" alt="Postre corazón">
        </div>
        <div class="imagen">
            <img src="../images/panes/piedra.jpeg" alt="Pastel delicioso">
        </div>
        <div class="imagen">
            <img src="../images/panes/quesadilla.jpeg" alt="Pastel gourmet">
        </div>
    </div>
    </section>

   <?php include_once("../admin/footer.php"); ?>
   
<script src="../js/index.js" defer></script>
<script src="../js/user.js" defer></script>
</body>
</html>
