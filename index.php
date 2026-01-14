<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marco Aldana | Frontend Designer</title>
  <link rel="shortcut icon" href="img/icono_2_blue.png" type="image/x-icon">
  <!-- STYLE GLOBAL, TABLET AND MOVIL -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/movil.css">
  <!-- SCRIPT OF FONTAWESOME -->
  <script src="https://kit.fontawesome.com/228ea9976a.js" crossorigin="anonymous"></script>
  <!-- SCRIPT OF JQUERY -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- SCRIPT OF CAPTCHA -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <!-- SECTION FOR THE PRESENT -->
  <section class="content_present">
    <!-- SECTION FOR THE HEADER -->
    <header class="menu">
      <figure class="logo">
        <img src="img/logo_2_white.png" alt="Logo">
      </figure>

      <div class="menu_toggle" id="menu_toggle">
        <i id="menu_icon" class="fas fa-bars"></i>
      </div>

      <nav class="nav_menu" id="nav_menu">
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="#opcion1">Sobre mi</a></li>
          <li><a href="#opcion2">Habilidades</a></li>
          <li><a href="#opcion3">Servicios</a></li>
          <li><a href="#opcion4">Contacto</a></li>
          <li><a href="portafolio.php">Portafolio</a></li>
        </ul>
      </nav>
    </header>

    <div class="title_present">
      <figure class="present_img">
        <img src="img/perfil_2.png" alt="Foto">
      </figure><br>
      <div class="present_info">
        <div class="info_present">
          <h1>Marco Aldana</h1>
          <p>ingeniero en sistemas computacionales</p>
        </div>
        <div class="btn">
          <a href="https://www.linkedin.com/in/marco-aldana-554370351/"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="https://www.behance.net/marcoaaldana"><i class="fa-brands fa-behance"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION FOR THE PROFILE -->
  <section class="content_profile" id="opcion1">
    <h2>Sobre mi</h2><br>
    <p>Soy Ingeniero en Sistemas Computacionales con una gran pasión por la tecnología y la creación de soluciones digitales eficientes. Me considero una persona comprometida y dedicada, con un fuerte enfoque en la mejora continua y en enfrentar desafíos que me permitan aplicar mis habilidades técnicas para resolver problemas de manera creativa y eficaz.</p><br>
    <p>Mi enfoque profesional está centrado en brindar soluciones tecnológicas de alto rendimiento, siempre priorizando la calidad y la experiencia del usuario. A lo largo de mi carrera, he desarrollado una mentalidad orientada a la optimización de procesos y la creación de aplicaciones innovadoras y funcionales.</p><br>
    <p>Estoy en búsqueda de un entorno que no solo me ofrezca estabilidad laboral, sino también la oportunidad de formar parte de un equipo con visión de futuro, donde pueda seguir aprendiendo y explorando nuevas tecnologías. Mi objetivo es aportar activamente al crecimiento de la organización mientras continúo con mi desarrollo personal y profesional.</p><br>
    <p>Les dejo mi link para descargar mi curriculum.</p><br>
    <div class="btn_cv">
      <a href="docs/CV-Marco-A-Aldana-Ley.pdf" target="_blank">Descargar CV<i class="fa-solid fa-download"></i></a>
    </div>
  </section>

  <!-- SECTION FOR THE SKILLS -->
  <section class="content_skills" id="opcion2">
    <h2>Habilidades</h2><br>
    <div class="skills_center">
      <div class="skills_left">
        <h3>Habilidades Profesional</h3>
        <article>
          <div class="skill_info">
            <strong>Proactivo</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="40"></div>
            </div>
          </div>
          <span class="percentage">40%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Adaptabilidad</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="45"></div>
            </div>
          </div>
          <span class="percentage">45%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Gestión de tiempo</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="70"></div>
            </div>
          </div>
          <span class="percentage">70%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Trabajo en equipo</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="50"></div>
            </div>
          </div>
          <span class="percentage">50%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Organización</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="50"></div>
            </div>
          </div>
          <span class="percentage">50%</span>
        </article>
      </div>
      <div class="skills_right">
        <h3>Habilidades Técnicas</h3>
        <article>
          <div class="skill_info">
            <strong>Diseño UX/UI</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="70"></div>
            </div>
          </div>
          <span class="percentage">70%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Desarrollo Front-end</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="50"></div>
            </div>
          </div>
          <span class="percentage">50%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Desarrollo Back-end</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="50"></div>
            </div>
          </div>
          <span class="percentage">50%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Cloud Computing</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="30"></div>
            </div>
          </div>
          <span class="percentage">30%</span>
        </article>
        <article>
          <div class="skill_info">
            <strong>Control de versiones</strong>
            <div class="progress-container">
              <div class="progress-bar" data-value="60"></div>
            </div>
          </div>
          <span class="percentage">60%</span>
        </article>
      </div>
    </div>
  </section>

  <!-- SECTION FOR THE KNOWLEDGE -->
  <section class="content_knowledge" id="opcion3">
    <h2>Servicios</h2><br>
    <div class="knowledge">
      <article>
        <div class="article-icon-title">
          <i class="fa-solid fa-palette"></i>
          <h3>Diseñador</h3>
        </div>
        <ol class="checklist">
          <li>Diseño UI/UX.</li>
          <li>Maquetación Web.</li>
          <li>Diseño de logos.</li>
          <li>Optimizo el rendimiento.</li>
          <li>Rediseño de interfaces.</li>
        </ol>
        <div class="btn-container">
          <a href="#opcion4" class="contact-btn">Contáctame</a>
        </div>
      </article>
      <article>
        <div class="article-icon-title">
          <i class="fa-solid fa-code"></i>
          <h3>Desarrollador Front-end</h3>
        </div>
        <ol class="checklist">
          <li>Desarrollo de interfaces.</li>
          <li>Framework: React, Nextjs y Laravel.</li>
          <li>Aprendiendo: Angular y Django.</li>
          <li>Interactividad y animaciones.</li>
          <li>Consumo de APIs del Back-end.</li>
        </ol>
        <div class="btn-container">
          <a href="#opcion4" class="contact-btn">Contáctame</a>
        </div>
      </article>
      <article>
        <div class="article-icon-title">
          <i class="fa-solid fa-database"></i>
          <h3>Desarrollador Back-end</h3>
        </div>
        <ol class="checklist">
          <li>Gestión de bases de datos.</li>
          <li>Autentificación y seguridad.</li>
          <li>Despliegue de proyectos.</li>
          <li>Optimizo el rendimiento.</li>
          <li>Desarrollo de API RESTful.</li>
        </ol>
        <div class="btn-container">
          <a href="#opcion4" class="contact-btn">Contáctame</a>
        </div>
      </article>
    </div>
  </section>

  <!-- SECTION FOR THE CONTACT -->
  <section class="content_contact" id="opcion4">
    <h2>Contacto</h2><br>
    <div class="contact_center">
      <div class="contact_left">
        <div id="form-message" class="form-message"></div>

        <form action="submit.php" id="form-validation" method="POST" novalidate>
          <label for="name">Nombre *</label>
          <input type="text" id="name" name="name">
          <small class="error-message">Dato requerido.</small>

          <label for="email">Correo electrónico *</label>
          <input type="email" id="email" name="email">
          <small class="error-message">Dato requerido.</small>

          <label for="subject">Asunto *</label>
          <select name="subject" id="subject">
            <option value="" disabled selected>Seleccione una opción</option>
            <option value="Diseño de logo o página web">Diseño de logo o página web</option>
            <option value="Programación de página web">Programación de página web</option>
            <option value="Otro">Otro</option>
          </select>
          <small class="error-message">Dato requerido.</small>

          <label for="message">Mensaje *</label>
          <textarea name="message" id="message"></textarea>
          <small class="error-message">Dato requerido.</small>

          <!-- CONTENT FOR THE RECAPTCHA -->
          <div class="g-recaptcha" data-sitekey="6LcYbDcrAAAAAHkGqnjUA0aS2a5atH-mftL4Ca8Y"></div>

          <button type="submit">Enviar <i class="fa-solid fa-paper-plane"></i></button>
        </form>
      </div>
      <!-- <div class="contact_right">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.5048710618075!2d-89.62473712599136!3d21.01247558834012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f5676a65077d641%3A0x39dfe74777312656!2sTecNM%20-%20Campus%20M%C3%A9rida!5e0!3m2!1ses!2smx!4v1746132029278!5m2!1ses!2smx" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div> -->

      <figure class="contact_right">
        <img src="img/contacto.jpg" alt="Contato">
      </figure>
    </div>
  </section>

  <?php
    include 'footer.php';
  ?>

  <!-- SCRIPT -->
  <script>
    // SCRIPT PARA EL MENÚ
    document.getElementById("menu_toggle").addEventListener("click", function () {
      const menu = document.getElementById("nav_menu");
      const icon = document.getElementById("menu_icon");

      menu.classList.toggle("active");

      if (menu.classList.contains("active")) {
        document.body.style.overflow = "hidden";
        icon.classList.remove("fa-bars");
        icon.classList.add("fa-times");
      } else {
        document.body.style.overflow = "";
        icon.classList.remove("fa-times");
        icon.classList.add("fa-bars");
      }
    });

    // CERRAR MENÚ AL HACER CLICK EN UNA OPCIÓN
    document.querySelectorAll(".nav_menu ul li a").forEach((link) => {
      link.addEventListener("click", function () {
        const menu = document.getElementById("nav_menu");
        menu.classList.remove("active");
        document.body.style.overflow = ""; // Restaurar scroll
      });
    });

    // DETECTAR SCROLL EN DESKTOP Y CAMBIAR COLORES DEL MENÚ Y OPCIONES
    window.addEventListener("scroll", function () {
      const menu = document.querySelector(".menu");
      const navMenu = document.querySelector(".nav_menu");

      if (window.scrollY > 50) { // Si baja más de 50px
        menu.classList.add("scrolled");
        navMenu.classList.add("scrolled-menu");
      } else {
        menu.classList.remove("scrolled");
        navMenu.classList.remove("scrolled-menu");
      }
    });

    // SCRIPT TO HIDE SCROLL
    const icono = document.getElementById("back_to_top");
    const primeraSeccion = document.querySelector(".content_present");

    window.addEventListener("scroll", function() {
      // Obtener la posición de la primera sección
      const sectionBottom = primeraSeccion.getBoundingClientRect().bottom;

      if (sectionBottom < window.innerHeight / 2) {
        // Si la primera sección ya no está visible, mostrar el icono
        icono.classList.add("show");
        icono.classList.remove("hide");
      } else {
        // Ocultar el icono si el usuario vuelve a la primera sección
        icono.classList.add("hide");
        setTimeout(() => {
          icono.classList.remove("show");
        }, 300);
      }
    });

    // SCRIPT FOR THE FORM OF CONTACT
    const form = document.getElementById('form-validation');
    const fields = form.querySelectorAll('input, textarea, select');
    const messageContainer = document.getElementById('form-message');

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      let isValid = true;
      messageContainer.style.display = 'none';
      messageContainer.className = 'form-message';
      messageContainer.textContent = '';

      // Validación de campos vacíos y formato email
      fields.forEach((field) => {
        const value = field.value.trim();
        const errorMessage = field.nextElementSibling;

        field.classList.remove('error', 'warning');
        errorMessage.style.display = 'none';

        if (value === '') {
          field.classList.add('error');
          errorMessage.textContent = 'Campo obligatorio.';
          errorMessage.style.display = 'block';

          messageContainer.innerHTML = 'Todos los campos son obligatorios.';
          messageContainer.classList.add('error');
          messageContainer.style.display = 'block';

          isValid = false;
        } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
          field.classList.add('warning');
          errorMessage.textContent = 'Formato incorrecto.';
          errorMessage.style.display = 'block';

          messageContainer.innerHTML = 'El correo electrónico no tiene el formato correcto.<br>Ejemplo: xxxxx@xxxxx.com';
          messageContainer.classList.add('warning');
          messageContainer.style.display = 'block';

          isValid = false;
        }
      });

      // ⛔ IMPORTANTE: Solo si no hay errores en los campos, validamos el Captcha
      if (isValid) {
        const captchaResponse = grecaptcha.getResponse();
        if (!captchaResponse) {
          messageContainer.textContent = 'Verifica el reCAPTCHA para continuar.';
          messageContainer.classList.add('error');
          messageContainer.style.display = 'block';
          return; // Detener aquí
        }

        // Si todo es válido, enviar el formulario
        const formData = new FormData(form);
        fetch('submit.php', {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            messageContainer.textContent = 'Mensaje enviado con éxito.';
            messageContainer.classList.add('success');
            messageContainer.style.display = 'block';
            form.reset();
            grecaptcha.reset();
          } else {
            messageContainer.textContent = 'Error: ' + data.message;
            messageContainer.classList.add('error');
            messageContainer.style.display = 'block';
          }
        })
        .catch(error => {
          messageContainer.textContent = 'Ocurrió un error. Intente nuevamente.';
          messageContainer.classList.add('error');
          messageContainer.style.display = 'block';
          console.error(error);
        });
      }
    });

    // Oculta errores al escribir o cambiar
    fields.forEach((field) => {
      const hideError = () => {
        if (field.value.trim() !== '') {
          field.classList.remove('error', 'warning');
          field.nextElementSibling.style.display = 'none';
        }
      };

      field.addEventListener('input', hideError);
      field.addEventListener('change', hideError);
    });

    // SCRIPT FOR THE ARROW
    $('#back_to_top').click(function () {
      $('body,html').animate(
        {
          scrollTop: 0
        }, 500
      );
      return false;
    });









    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        const bars = entry.target.querySelectorAll('.progress-bar');

        if (entry.isIntersecting) {
          // ANIMAR CUANDO ENTRA A LA SECCIÓN
          bars.forEach(bar => {
            const value = parseInt(bar.getAttribute('data-value'));
            let count = 0;
            const percentText = bar.closest('article').querySelector('.percentage');

            const animationInterval = 1500;
            const stepTime = animationInterval / value;

            // Guardamos el intervalo para poder detenerlo luego si se necesita
            const interval = setInterval(() => {
              if (count <= value) {
                bar.style.width = count + '%';
                if (percentText) percentText.textContent = count + '%';
                count++;
              } else {
                clearInterval(interval);
              }
            }, stepTime);

            // Guarda el ID del intervalo para detenerlo si sale de la sección
            bar.dataset.intervalId = interval;
          });

        } else {
          // RESET CUANDO SALE DE LA SECCIÓN
          bars.forEach(bar => {
            const percentText = bar.closest('article').querySelector('.percentage');

            // Detener animación anterior si está activa
            if (bar.dataset.intervalId) {
              clearInterval(bar.dataset.intervalId);
              delete bar.dataset.intervalId;
            }

            // Resetear barra y texto
            bar.style.width = '0%';
            if (percentText) percentText.textContent = '0%';
          });
        }
      });
    }, { threshold: 0.1 });

    document.addEventListener("DOMContentLoaded", () => {
      const section = document.getElementById("opcion2");
      if (section) {
        observer.observe(section);
      }
    });
  </script>
</body>
</html>