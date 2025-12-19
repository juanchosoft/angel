<?php
include './include/head.php';
?>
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
              <img src="images/8(1).png" alt="Logo Angel Fyah" style="height: 100px;">
            </a>
          </div>
          
          <div class="col-md-5 text-right text-lg-left">
            <ul class="site-nav-ul js-clone-nav text-left d-none d-lg-inline-block">
              <li><a href="fotos.php" class="nav-link">GALERIA</a></li>
              <li><a href="produccion.php" class="nav-link">PRODUCCIONES</a></li>
              <li><a href="contacto.php" class="nav-link">CONTACTO</a></li>
            </ul>

            <ul class="site-nav-ul-none-onepage text-right d-inline-block d-lg-none">
              <li><a href="#" class="js-menu-toggle">Menu</a></li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
    <!-- END nav -->

    <div class="unslate_co--site-wrap">
      <div class="unslate_co--site-inner">
        <div class="lines-wrap">
          <div class="lines-inner">
            <div class="lines"></div>
          </div>
        </div>
        <!-- END lines -->
      
        <!-- Contenido principal (se desplaza independientemente del menú) -->
        <div class="row mt-5 justify-content-between" style="background-color: #000000;">
          <div class="col-lg-7 mb-5 mb-lg-0" style="margin-top: 90px;">
            <figure class="dotted-bg gsap-reveal-img ">
              <img src="images/1B2A7503.jpg" alt="Image" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-4 pr-lg-5" style="color: white; margin-top: 90px">
            <h1 class="heading gsap-reveal-hero">ANGEL ∼ EL FYAH ∼</h1>
            <p class="lead gsap-reveal">
              Es un artista apasionado por la música desde temprana edad, a sus 12 años el reggae marcó su vida positivamente y le dio inspiración para componer sus primeras canciones. 
              Su estilo y su enfoque valora tanto su creatividad libre como la conexión humana con su público. 
            </p>
            <p class="lead gsap-reveal">
              A sus 18 años fundó Los Viajeros en Colombia y recientemente se ha trasladado a España. Su presencia es cercana y auténtica,
              con una mentalidad de resiliencia, paciencia y evolución constante. En la entrevista profundiza en los retos…
              <br><a href="https://www.facebook.com/soylatinospain/videos/1145830443856445" target="_blank">(Aqui)</a>
            </p>
            <p class="gsap-reveal">
              <a href="https://www.facebook.com/angel.casanovaortiz" target="_blank" class="btn btn-outline-warning btn-custom-light">PERFIL</a>
            </p>
          </div>
        </div>
        <div class="section" style="background-color: #000000; padding: 7rem 0;">
          <div class="container">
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
      <!-- END Contact Section -->

      </div>
    </div>
    <?php
include './include/whatsapp.php';
?> 
<?php
include './include/footer.php';
?>

    <!-- Loader -->
    <div id="unslate_co--overlayer"></div>
    <div class="site-loader-wrap">
      <div class="site-loader"></div>
    </div>

    <script src="js/scripts-dist.js"></script>
    <script src="js/main.js"></script>

  </body>
</html>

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