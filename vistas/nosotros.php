<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros -panaderia la flor</title>
    <link rel="stylesheet" href="../css/nosotros.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
</head>
<body>

<!-- Encabezado -->
    <?php include_once("../admin/header.php"); ?>

    <div class="banner">
        <div class="banner-content">
            <h1>HISTORIA QUE INSPIRA DULZURA</h1>
            <p>Desde 1951, endulzando momentos en Juventino Rosas</p>
        </div>
    </div>
    <!-- Cuadro de Navegación -->
    <section class="navegacion-blog">
        <span>Inicio > <strong>Nosotros</strong></span>
    </section>

    <section class="historia container">
    <h2 class="titulo-historia text-center">HISTORIA QUE INSPIRA DULZURA</h2>

    <div class="container mt-5">
        <div class="historia-container">
            <p>
                La historia de nuestra panadería comienza en el año <span class="destacado">1951</span>, en un pequeño local en el corazón de <span class="destacado">Juventino Rosas</span>. Sus fundadores, <span class="destacado">diez hermanos</span>, crecieron en una familia humilde pero con una gran pasión por la panadería. Desde niños ayudaban a su madre a preparar pan en un viejo horno de piedra, aprendiendo los secretos del horneado perfecto.
            </p>
            <p>
                Inspirados por su amor por la repostería, abrieron su primera panadería con un pequeño mostrador de madera y un aroma irresistible. La comunidad pronto la adoptó como su lugar favorito, y la demanda creció rápidamente. Los clientes llegaban de comunidades cercanas para probar el <span class="destacado">pan de nata, las conchas doradas y los buñuelos crujientes</span>.
            </p>
            <p>
                Con el paso de los años, y gracias a su esfuerzo incansable, la panadería amplió su producción y abrió nuevas sucursales. En la década de los 70, los hermanos decidieron expandirse aún más, siempre manteniendo su compromiso de <span class="destacado">elaborar pan con calidad y respeto por la tradición</span>.
            </p>
            <p>
                Hoy, la panadería que nació en un pequeño rincón de Juventino Rosas es reconocida en todo el país. Durante más de <span class="destacado">70 años</span>, hemos visto crecer generaciones de familias, compartiendo con ellas momentos especiales: desayunos, celebraciones y meriendas en torno a un pan recién horneado.
            </p>
            <p>
                <span class="destacado">Porque en cada mordida hay una historia, y en cada historia, hay un pedazo de nuestro corazón.</span>
            </p>
        </div>
    </div>
    </section>
    <section class="mision">
        <div class="mision-container">
            <div class="mision-texto">
                <h2>Nuestra Misión</h2>
                <p>Desde nuestra fundación en 1951 en Juventino Rosas, nos hemos dedicado a endulzar los momentos de cada invitado con nuestros productos auténticos y un enfoque humano.</p>
            </div>
            <div class="mision-imagenes">
                <img src="../images/pan_dia_muerto.jpg" alt="Pan recién horneado">
                <img src="../images/pan_artesanal.png" alt="Pastel decorado artesanalmente">
            </div>
        </div>
    </section>
    <section class="historia-section">
    <h2 class="historia-title">Nuestra Historia</h2>

    <div class="historia-slider">
        <div class="historia-slide">
            <img src="../images/1951.webp" alt="Panadería en 1951">
            <p class="texto-historia">1951 - Se abre la primera panadería en Juventino Rosas, fundada por los 10 hermanos, con la visión de ofrecer pan artesanal con recetas familiares.</p>
        </div>
        <div class="historia-slide">
            <img src="../images/1975.webp" alt="Expansión de la panadería">
            <p class="texto-historia">1975 - Con el crecimiento de la ciudad y el apoyo de la comunidad, la panadería se expande, convirtiéndose en un punto de referencia en la región.</p>
        </div>
        <div class="historia-slide">
            <img src="../images/1990.webp" alt="Modernización">
            <p class="texto-historia">1990 - La tercera generación de la familia incorpora tecnología moderna sin perder la esencia del pan tradicional.</p>
        </div>
        <div class="historia-slide">
            <img src="../images/2025.webp" alt="Actualidad">
            <p class="texto-historia">2025 - La panadería sigue creciendo con más de 70 años de historia, manteniendo su calidad y tradición.</p>
        </div>
    </div>

    <div class="year-navigation">
        <button class="caja-year" onclick="$('.historia-slider').slick('slickGoTo', 0)">1951</button>
        <button class="caja-year" onclick="$('.historia-slider').slick('slickGoTo', 1)">1975</button>
        <button class="caja-year" onclick="$('.historia-slider').slick('slickGoTo', 2)">1990</button>
        <button class="caja-year" onclick="$('.historia-slider').slick('slickGoTo', 3)">2024</button>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $('.historia-slider').slick({
            dots: true,
            infinite: true,
            speed: 500,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            adaptiveHeight: true
        });
    });
</script>
    
<!-- Pie de Página -->
   <?php include_once("../admin/footer.php"); ?>

<script src="../js/index.js" defer></script>
<script src="../js/user.js" defer></script>
</body>
</html>