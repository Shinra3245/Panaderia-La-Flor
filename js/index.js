$(document).ready(function(){
    $('.testimonial-slider').slick({
        slidesToShow: 2, // Muestra 2 comentarios a la vez
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        dots: true, // Activa los puntos de navegación
        arrows: true, // Activa las flechas de navegación
        prevArrow: '<button class="slick-prev">❮</button>',
        nextArrow: '<button class="slick-next">❯</button>',
        responsive: [
            {
                breakpoint: 768, 
                settings: {
                    slidesToShow: 1
                }
            }
        ]
    });
});
