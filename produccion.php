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

    <div class="unslate_co--site-wrap">
      <div class="unslate_co--site-inner">
        <div class="lines-wrap">
          <div class="lines-inner">
            <div class="lines"></div>
          </div>
        </div>
        <!-- END lines -->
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
              <ul class="site-nav-ul-none-onepage text-right d-inline-block d-lg-none">
                <li><a href="#" class="js-menu-toggle">Menu</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>
      <!-- END nav -->

      <!-- Hero Section -->
      <div style="background-image: url('images/ANGEL\ EL\ FYAH-BANNER.jpg');" id="home-section">
        <div class="container">
          <div class="row align-items-center justify-content-center text-center">
          </div>
        </div>
        <div class="overlay" style="background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);"></div>
      </div>
      <!-- END Hero Section -->
          
        <!-- Releases Section -->
        <div class="section" id="releases-section" style="background: linear-gradient(135deg, #000000 0%, #1a0d00 50%, #000000 100%); padding: 7rem 0;">
          <div class="container">
            <div class="row justify-content-center mb-5">
              <div class="col-md-8 text-center" data-aos="fade-up">
                <h2 class="section-title mb-4">PRODUCCIONES</h2>
                 <p class="text-white lead" style="text-align: justify; width: 100%;">
                    Ha participado como productor, co-productor, arreglista y/o compositor en más de 30 producciones, 
                    algunas de estas son las siguientes:
                 </p>
              </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <iframe style="border-radius:12px" 
                        src="https://open.spotify.com/embed/track/6rb3bzuxJHRT7HmYiZcnu3?utm_source=generator" 
                        width="100%" 
                        height="152" 
                        frameBorder="0" 
                        allowfullscreen="" 
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                        loading="lazy">
                    </iframe>
                </div>
                <div class="col-md-4 mb-4">
                    <iframe style="border-radius:12px" 
                        src="https://open.spotify.com/embed/track/3qxD6zzhbK3wc7yGZyQ756?utm_source=generator" 
                        width="100%" 
                        height="152" 
                        frameBorder="0" 
                        allowfullscreen="" 
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                        loading="lazy">
                    </iframe>
                </div>
                <div class="col-md-4 mb-4"> <!-- Cambié de col-md-6 a col-md-4 -->
                    <iframe style="border-radius:12px" 
                        src="https://open.spotify.com/embed/track/43INc4fBJWDm0lRQnHQeig?utm_source=generator" 
                        width="100%" 
                        height="152" 
                        frameBorder="0" 
                        allowfullscreen="" 
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <iframe style="border-radius:12px" 
                        src="https://open.spotify.com/embed/track/6gRkBgIweTX2Kgw52qVRSq?utm_source=generator" 
                        width="100%" 
                        height="152" 
                        frameBorder="0" 
                        allowfullscreen="" 
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                        loading="lazy">
                    </iframe>
                </div>
                <div class="col-md-4 mb-4">
                    <iframe style="border-radius:12px" 
                        src="https://open.spotify.com/embed/track/2Z55gGucqlIQ4ODquMUWbR?utm_source=generator" 
                        width="100%" 
                        height="152" 
                        frameBorder="0" 
                        allowfullscreen="" 
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
         
        <!-- END Releases Section -->
          
       <?php
include './include/whatsapp.php';
?>
        <?php
include './include/footer.php';
?>
    </div>

    <!-- Loader -->
    <div id="unslate_co--overlayer"></div>
    <div class="site-loader-wrap">
      <div class="site-loader"></div>
    </div>

    <script src="js/scripts-dist.js"></script>
    <script src="js/main.js"></script>

  </body>
</html>

<style>
  


</style>

<div class="reggae-fire">
  <!-- Partículas de fuego generadas dinámicamente -->
</div>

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
