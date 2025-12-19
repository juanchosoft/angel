<?php
include './include/head.php';
?>
  <!-- INICIO DE MENU MOVIL -->
  <body data-spy="scroll" data-target=".site-nav-target" data-offset="200">
    <nav class="unslate_co--site-mobile-menu">
      <div class="close-wrap d-flex">
        <a href="#" class="d-flex ml-auto js-menu-toggle">
          <span class="close-label">Close</span>
          <div class="close-times">
            <span class="bar1"></span>
            <span class="bar2"></span>
          </div>
        </a>
      </div>
      <div class="site-mobile-inner"></div>
    </nav>
    <div class="unslate_co--site-wrap">
      <div class="unslate_co--site-inner">
        <div class="lines-wrap">
          <div class="lines-inner">
            <div class="lines"></div>
          </div>
        </div>
        <!-- FIN MENU MOVIL -->
        <!-- INICIO DE MENU -->
        <nav class="unslate_co--site-nav site-nav-target">
          <div class="container">
            <div class="row align-items-center justify-content-between text-left">
              <div class="col-md-5 text-right">
                <ul class="site-nav-ul js-clone-nav text-left d-none d-lg-inline-block">
                  <li class="has-children">
                    <a href="index.php" class="nav-link">HOME</a>
                  </li>
                  <li><a href="lanzamiento.php" class="nav-link">LANZAMIENTOS</a></li>
                  <li><a href="bio.php" class="nav-link">BIOGRAFIA</a></li>
                </ul>
              </div>
              <div class="site-logo pos-absolute">
                <a href="index.php" class="unslate_co--site-logo">
                  <img src="images/8(1).png" alt="Logo Angel Fyah" style="height: 90px;">
                </a>
              </div>
              <div class="col-md-5 text-right text-lg-left">
                <ul class="site-nav-ul js-clone-nav text-left d-none d-lg-inline-block">
                  <li><a href="fotos.php" class="nav-link">GALERIA</a></li>
                  <li><a href="produccion.php" class="nav-link">PRODUCCIONES</a></li>
                  <li><a href="contacto.php" class="nav-link">CONTACTO</a></li>
                </ul>
                <!-- MENU MOBILE -->
                <ul class="site-nav-ul-none-onepage text-right d-inline-block d-lg-none">
                  <li><a href="#" class="js-menu-toggle">Menu</a></li>
                </ul>
              </div>
            </div>
          </div>
        </nav>
        <!-- FIN MENU -->
        <!-- INICIO BANNER -->
        <div class="cover-v1 jarallax overlay" style="background-image: url('images/ANGEL\ EL\ FYAH-BANNER.jpg');" id="home-section">
          <div class="container">
            <div class="row align-items-center justify-content-center text-center">
            </div>
          </div>
          <div class="overlay" style="background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);"></div>
        </div>
        <!-- FIN BANNER -->
        <!-- INICIO SECCION DE BIOGRAFIA -->
        <div class="section" id="about-section" style="background: #000; padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-between">
              <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-up">
                <img src="images/1B2A7963.jpg" alt="Angel El Fyah" class="img-fluid" style="border-radius: 5px; box-shadow: 0 10px 30px rgba(255,140,0,0.3);">
              </div>
              <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="section-title mb-4">SOBRE ANGEL EL FYAH</h2>
                <p class="text-white" style="font-size: 1.1rem; line-height: 1.8;">
                  Es un artista colombiano que fusiona diferentes ritmos latinos y caribeños con letras ardientes y vibrantes. 
                  Su música transporta a las raíces del reggae mientras incorpora elementos modernos que resuenan con audiencias de todas las edades.
                </p>
                <p class="text-white" style="font-size: 1.1rem; line-height: 1.8;">
                  Con una energía poderosa y un mensaje de positividad, Angel ha compartido escenario con grandes figuras del género y continúa
                  expandiendo su impacto en la escena musical internacional.
                </p>
                <div class="mt-5">
                  <a href="bio.php" class="btn btn-outline-warning px-4" style="border-radius: 30px;">
                    Ver Biografía Completa
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- FIN SECCIÓN DE BIOGRAFIA -->
        <!-- INICIO SECCION DE LANZAMIENTO -->
        <div class="section" style="background-color: #000000;" id="releases-section" style="padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-center mb-5">
              <div class="col-md-8 text-center" data-aos="fade-up">
                <h2 class="section-title mb-4">ÚLTIMOS LANZAMIENTOS</h2>
                <p class="text-white lead">Descubre la música más reciente de Angel El Fyah</p>
              </div>
            </div>        
            <div class="row">
                  <!-- Canción 2 -->
              <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="release-card">
                  <a href="https://open.spotify.com/track/6Y4m2IUFoez8rROvaMlBt6?si=0DcmrG_XQr-xss1ecm_s7w" target="_blank" class="d-block">
                    <img src="images/tu_y_yo.jpg" alt="Tu y Yo - Angel El Fyah" class="img-fluid">
                  </a>
                  <div class="p-4">
                    <h3 class="h5 text-white">Tú y Yo</h3>
                    <p class="text-muted">2025</p>
                    <a href="https://open.spotify.com/track/6Y4m2IUFoez8rROvaMlBt6?si=0DcmrG_XQr-xss1ecm_s7w" target="_blank" class="btn btn-sm btn-outline-warning">Escuchar</a>
                  </div>
                </div>
              </div>
              <!-- canción 1-->
              <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="release-card">
                  <a href="https://www.youtube.com/watch?v=0T3E3LErf4U&list=OLAK5uy_mhYTQyC1Lm81pZoceABE4aP9ZQaRMrlBs" target="_blank" class="d-block">
                    <img src="images/wayoyo2.jpg" alt="Álbum 3" class="img-fluid">
                  </a>
                  <div class="p-4">
                    <h3 class="h5 text-white">Wayoyo</h3>
                    <p class="text-muted">2025</p>
                    <a href="https://www.youtube.com/watch?v=0T3E3LErf4U&list=OLAK5uy_mhYTQyC1Lm81pZoceABE4aP9ZQaRMrlBs" target="_blank" class="btn btn-sm btn-outline-warning">Escuchar</a>
                  </div>
                </div>
              </div>
              <!-- canción  2-->
              <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="release-card">
                  <a href="https://www.youtube.com/watch?v=StzVPKPmcY0" target="_blank" class="d-block">
                    <img src="images/waina.jpg" alt="Álbum 3" class="img-fluid">
                  </a>
                  <div class="p-4">
                    <h3 class="h5 text-white">Waina</h3>
                    <p class="text-muted">2025</p>
                    <a href="https://www.youtube.com/watch?v=StzVPKPmcY0" target="_blank" class="btn btn-sm btn-outline-warning">Escuchar</a>
                  </div>
                </div>
              </div>
          
            </div>
            <div class="row mt-5">
              <div class="col-12 text-center" data-aos="fade-up">
                <a href="lanzamiento.php" class="btn btn-warning px-5 py-3" style="border-radius: 30px;">
                  Ver Todos los Lanzamientos
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- FIN SECCION DE LANZAMIENTO-->
        <!-- INICIO SECCION DE GALERIA -->
        <div class="section" style="background: #000; padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-center mb-5">
              <div class="col-md-8 text-center" data-aos="fade-up">
                <h2 class="section-title mb-4">GALERÍA</h2>
                <p class="text-white lead">Momentos en el escenario y detrás de cámaras</p>
              </div>
            </div>
            <div class="row gutter-1 gallery mt-5">
              <!-- Imagen 5 -->
              <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                <a href="images/1B2A7817.jpg" class="gallery-item" data-fancybox="gallery">
                  <img src="images/1B2A7817.jpg" alt="Show 1" class="img-fluid">
                  <div class="gallery-item-overlay">
                  </div>
                </a>
              </div>
              <!-- Imagen 6 -->
              <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <a href="images/1B2A7884(2).jpg" class="gallery-item" data-fancybox="gallery">
                  <img src="images/1B2A7884(2).jpg" alt="Show 2" class="img-fluid">
                  <div class="gallery-item-overlay">
                  </div>
                </a>
              </div>
              <!-- Imagen 7 -->
              <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <a href="images/1B2A7481.jpg" class="gallery-item" data-fancybox="gallery">
                  <img src="images/1B2A7481.jpg" alt="Show 3" class="img-fluid">
                  <div class="gallery-item-overlay">
                  </div>
                </a>
              </div>
              <!-- Imagen 8 -->
              <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <a href="images/1B2A7711(1).jpg" class="gallery-item" data-fancybox="gallery">
                  <img src="images/1B2A7711(1).jpg" alt="Show 4" class="img-fluid">
                  <div class="gallery-item-overlay">
                  </div>
                </a>
              </div>
            </div>
            <div class="row mt-5">
              <div class="col-12 text-center" data-aos="fade-up">
                <a href="fotos.php" class="btn btn-outline-warning px-5 py-3" style="border-radius: 30px;">
                  Ver Galería Completa
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- FIN SECCION DE GALERIA-->
        <!-- SECCION VIDEO -->
       <div class="section" style="background-color: #000000; padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-center mb-5">
              <div class="col-md-8 text-center" data-aos="fade-up">
                <h2 class="section-title mb-4">VIDEO DESTACADO</h2>
              </div>
            </div>

            <div class="row justify-content-center mb-5">
              <div class="col-lg-10" data-aos="fade-up">
                <div class="video-container">
                  <video 
                    src="video/WAINA+20K.MOV"
                    width="100%"
                    height="500"
                    controls
                    autoplay
                    muted
                    playsinline
                    style="border-radius: 12px;">
                  </video>
                </div>
              </div>
            </div>

            <div class="row justify-content-center">
              <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
                <div class="video-container">
                  <iframe 
                    width="100%" 
                    height="500" 
                    src="https://www.youtube.com/embed/hUc5uri44_c?autoplay=0&mute=0"
                    frameborder="0"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="border-radius: 12px;">
                  </iframe>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- FIN SECCION VIDEO -->
        <!-- INICIO SECCIÓN DE CONTACTO -->
        <div class="section" style="background: #000; padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-between">
              <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-up">
                <h2 class="section-title mb-4">CONTACTO</h2>
                <p class="text-white mb-5" style="font-size: 1.1rem;">
                  ¿Interesado en contrataciones, colaboraciones o quieres enviar un mensaje? Contáctanos a través del formulario o directamente por nuestras redes sociales.
                </p>
                <div class="mb-4">
                  <h3 class="h6 text-white">Email</h3>
                  <p>angelelfyah@gmail.com</p>
                </div>
                <div class="site-logo pos-absolute">
                  <a href="index.php" class="unslate_co--site-logo">
                    <img src="images/5_1.jpg" alt="Logo Angel Fyah" style="height: 120px; width: 120px; border-radius: 50%; object-fit: cover;">
                  </a>
                </div>
              </div>
              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <form method="post" class="contact-form">
                  <div class="form-group">
                    <input type="text" class="form-control" placeholder="Nombre">
                  </div>
                  <div class="form-group">
                    <input type="email" class="form-control" placeholder="Email">
                  </div>
                  <div class="form-group">
                    <input type="text" class="form-control" placeholder="Asunto">
                  </div>
                  <div class="form-group">
                    <textarea cols="30" rows="5" class="form-control" placeholder="Mensaje"></textarea>
                  </div>
                  <div class="form-group">
                    <input type="submit" class="btn btn-warning py-3 px-5" value="Enviar Mensaje" style="border-radius: 30px;">
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- SECCIÓN DE SPOTIFY - Versión mejorada -->
          <div class="spotify-section" style="background: #000; padding: 3rem 0;">
            <div class="container">
              <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10" data-aos="fade-up">
                  <div class="spotify-embed-container">
                    <iframe style="border-radius:12px" 
                      src="https://open.spotify.com/embed/artist/1Ns1QJYhsTi3kKHr2v6Apy?utm_source=generator" 
                      width="100%" 
                      height="250"
                      frameBorder="0" 
                      allowfullscreen="" 
                      allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                      loading="lazy">
                    </iframe>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>  
        <!-- FIN DE SECCIÓN DE CONTACTO -->
        <?php
include './include/whatsapp.php';
?>
        <?php
include './include/footer.php';
?>
      </div>
    </div>
    <!-- Loader -->
    <div id="unslate_co--overlayer"></div>
    <div class="site-loader-wrap">
    <div class="site-loader"></div>
    </div>
    <script src="js/scripts-dist.js"></script>
    <script src="js/main.js"></script>
    
<script>
   document.addEventListener('DOMContentLoaded', function() {
    const footer = document.querySelector('.unslate_co--footer');
    
    // Crear elementos del atardecer
    const sunset = document.createElement('div');
    sunset.className = 'sunset';
    footer.appendChild(sunset);
    
    const sun = document.createElement('div');
    sun.className = 'sun';
    sunset.appendChild(sun);
    
    const palm = document.createElement('div');
    palm.className = 'palm-shadow';
    sunset.appendChild(palm);
    
    const wave = document.createElement('div');
    wave.className = 'wave';
    footer.appendChild(wave);
    
    // Efecto hover
    footer.addEventListener('mouseenter', function() {
      sunset.style.height = '180px';
      sunset.style.opacity = '0.9';
    });
    
    footer.addEventListener('mouseleave', function() {
      sunset.style.height = '150px';
      sunset.style.opacity = '0.7';
    });
  });
</script>