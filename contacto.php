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
        <div class="container" >
          <div class="row align-items-center justify-content-center text-center">
          </div>
        </div>
        <div class="overlay" style="background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);"></div>
      </div>
      <!-- END Hero Section -->

        <!-- SECCIÓN DE CONTACTO-->
        <div class="section pt-5 pb-5" id="contact-section">
        <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-10 text-center">
            <h2 class=" mb-4" style="margin-top: 171px;">
              <span style="position: relative; z-index: 2; color: white">CONÉCTATE CONMIGO</span>
            </h2>
            <p class="mb-5" style="color: #aaa; font-size: 1.1rem; max-width: 700px; margin: 0 auto;">
              ¿Tienes preguntas, propuestas o quieres colaborar? Envíame un mensaje y te responderé lo antes posible.
            </p>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="contact-form-wrapper">
              <form id="contactForm" class="contact-form">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group mb-4">
                      <label for="name">NOMBRE</label>
                      <input type="text" class="form-control" id="name" required>
                      <div class="input-highlight"></div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group mb-4">
                      <label for="email">EMAIL</label>
                      <input type="email" class="form-control" id="email" required>
                      <div class="input-highlight"></div>
                    </div>
                  </div>
                </div>
                <div class="form-group mb-4">
                  <label for="subject">ASUNTO</label>
                  <input type="text" class="form-control" id="subject" required>
                  <div class="input-highlight"></div>
                </div>
                <div class="form-group mb-4">
                  <label for="message">MENSAJE</label>
                  <textarea class="form-control" id="message" rows="5" required></textarea>
                  <div class="input-highlight"></div>
                </div>
                <div class="form-group text-center mt-5">
                  <button type="submit" class="btn btn-send-message">
                    <span style="position: relative; z-index: 2;">ENVIAR MENSAJE</span>
                    <span class="btn-fire-effect">🔥</span>
                    <span class="btn-hover-effect"></span>
                  </button>
                </div>
              </form>
              <div id="formSuccess" class="alert alert-success mt-4 text-center">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i> ¡Mensaje enviado con éxito! Te responderemos pronto.
              </div>
            </div>
          </div>
        </div>
        </div>
        </div>
        <!-- FIN SECCIÓN CONTACTO-->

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

  /* Estilos del formulario de contacto */
  .contact-form input:focus, 
  .contact-form textarea:focus {
    border-color: #ff8c00 !important;
    box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
    background-color: #222 !important;
  }
  
  .btn-primary:hover {
    background-color: #ff4500 !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 140, 0, 0.4);
  }
  
  .fire-effect {
    transition: all 0.3s;
  }
  
  .btn-primary:hover .fire-effect {
    transform: scale(1.3);
  }

  #contact-section {
        position: relative;
        overflow: hidden;
        padding: 80px 0;
        background: linear-gradient(to bottom, #000000, #0f0f23);
      }
      
      .section-heading {
        font-family: 'Staatliches', sans-serif;
        color: #fad770;
        letter-spacing: 3px;
        text-transform: uppercase;
        position: relative;
        display: inline-block;
        font-size: 2.5rem;
      }
      
      .section-heading:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 100%;
        height: 3px;
        background: #ff8c00;
      }
      
      .contact-form-wrapper {
        background: rgba(10, 10, 20, 0.8);
        border: 1px solid rgba(255, 140, 0, 0.3);
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(255, 140, 0, 0.1);
        position: relative;
        z-index: 2;
        backdrop-filter: blur(5px);
        transition: all 0.4s;
      }
      
      .contact-form-wrapper:hover {
        box-shadow: 0 15px 40px rgba(255, 140, 0, 0.2);
        border-color: rgba(255, 140, 0, 0.5);
      }
      
      .form-group {
        position: relative;
        margin-bottom: 1.5rem;
      }
      
      .form-control {
        background: rgba(20, 20, 30, 0.8);
        border: 1px solid #333;
        color: #fff;
        height: 50px;
        border-radius: 5px;
        transition: all 0.3s;
        padding-left: 20px;
      }
      
      textarea.form-control {
        min-height: 150px;
        padding-top: 15px;
      }
      
      .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        background: rgba(30, 30, 40, 0.8);
      }
      
      label {
        color: #fad770;
        font-weight: 500;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
      }
      
      .input-highlight {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: #ff8c00;
        transition: width 0.4s;
      }
      
      .form-control:focus + .input-highlight {
        width: 100%;
      }
      
      .btn-send-message {
        background: linear-gradient(to right, #ff8c00, #ff5e00);
        border: none;
        color: white;
        padding: 12px 40px;
        font-size: 1.1rem;
        letter-spacing: 1px;
        border-radius: 50px;
        position: relative;
        overflow: hidden;
        transition: all 0.4s;
        box-shadow: 0 5px 15px rgba(255, 140, 0, 0.3);
        font-family: 'Staatliches', sans-serif;
      }
      
      .btn-send-message:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 140, 0, 0.4);
      }
      
      .btn-fire-effect {
        position: absolute;
        top: 4px;
        right: 4px;
        font-size: 1.5rem;
        transform: rotate(20deg);
        z-index: 1;
        opacity: 0.7;
        transition: all 0.3s;
      }
      
      .btn-send-message:hover .btn-fire-effect {
        transform: rotate(0deg) scale(1.5);
        opacity: 1;
      }
      
      .btn-hover-effect {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.2), transparent);
        transform: skewX(-30deg);
        transition: all 0.6s;
      }
      
      .btn-send-message:hover .btn-hover-effect {
        left: 100%;
      }
      
      /* EFECTOS VISUALES */
      .music-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
      }
      
      .music-particle {
        position: absolute;
        background: rgba(255, 140, 0, 0.3);
        border-radius: 50%;
        pointer-events: none;
        animation: floatParticle linear infinite;
      }
      
      @keyframes floatParticle {
        0% {
          transform: translateY(0) rotate(0deg);
          opacity: 0;
        }
        10% {
          opacity: 1;
        }
        90% {
          opacity: 1;
        }
        100% {
          transform: translateY(-100vh) rotate(360deg);
          opacity: 0;
        }
      }
      
      
      
      @keyframes waveAnimation {
        0% { background-position-x: 0; }
        100% { background-position-x: 1440px; }
      }
      
      .form-glow-effect {
        position: absolute;
        top: -10px;
        left: -10px;
        right: -10px;
        bottom: -10px;
        border-radius: 15px;
        background: radial-gradient(circle at center, rgba(255,140,0,0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -1;
      }
      
      .contact-form-wrapper:hover .form-glow-effect {
        opacity: 1;
      }
      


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

  // Manejo del envío del formulario
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Aquí iría el código para enviar el formulario (AJAX, etc.)
    // Por ahora solo mostramos el mensaje de éxito
    
    // Mostrar mensaje de éxito
    document.getElementById('formSuccess').style.display = 'block';
    
    // Resetear formulario
    this.reset();
    
    // Ocultar mensaje después de 5 segundos
    setTimeout(function() {
      document.getElementById('formSuccess').style.display = 'none';
    }, 5000);
  });
</script>