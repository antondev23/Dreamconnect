<?php
include_once 'models/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $birthdate = $_POST['birthdate'];
        $sexo = $_POST['sexo'];
        $disability = $_POST['disability'];
        $skills = $_POST['skills'] ?? [];
        $otherSkill = $_POST['otherSkill'];
        $location = $_POST['location'];

        if (empty($nombre) || empty($apellido) || empty($username) || empty($email) || empty($password)) {
            throw new Exception("Todos los campos obligatorios deben estar completos.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo electrónico no es válido.");
        }

        $sqlCheck = "SELECT COUNT(*) FROM users WHERE username = :username OR email = :email";
        $queryCheck = $pdo->prepare($sqlCheck);
        $queryCheck->execute(['username' => $username, 'email' => $email]);
        if ($queryCheck->fetchColumn() > 0) {
            throw new Exception("El nombre de usuario o correo electrónico ya está registrado.");
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $pdo->beginTransaction();

        // INSERT actualizado solo con los campos del formulario
        $sql = "INSERT INTO users (
            nombre, apellido, username, email, password, birthdate, sexo, 
            disability_type, location, created_at
        ) VALUES (
            :nombre, :apellido, :username, :email, :password, :birthdate, :sexo, 
            :disability_type, :location, NOW()
        )";
        $query = $pdo->prepare($sql);
        $query->execute([
            'nombre' => $nombre,
            'apellido' => $apellido,
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'birthdate' => $birthdate ?: null,
            'sexo' => $sexo,
            'disability_type' => $disability,
            'location' => $location
        ]);

        $userId = $pdo->lastInsertId();

        // Guardar habilidades
        foreach ($skills as $skill) {
            if ($skill === 'otro' && !empty($otherSkill)) {
                $skill = $otherSkill;
            }
            if (!empty($skill)) {
                $sqlSkill = "INSERT INTO user_skills (user_id, skill_name) VALUES (:user_id, :skill_name)";
                $querySkill = $pdo->prepare($sqlSkill);
                $querySkill->execute([
                    'user_id' => $userId,
                    'skill_name' => $skill
                ]);
            }
        }

        $pdo->commit();

        session_start();
        $_SESSION['registro_exitoso'] = "Registro exitoso. ¡Bienvenido a DreamConnect!";
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>Error al registrar: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DreamConnect - Registrar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark nav-index" aria-label="Navegación principal">
    <div class="container-fluid">
      <a class="navbar-brand read" href="index.php">
        <img src="img/logo.jpeg" alt="Logo DreamConnect" class="img-fluid rounded-circle img-logo">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Alternar navegación">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link active read" href="index.php">Home</a>
          <a class="nav-link active read" href="quienesomos.php">Quienes somos</a>
          <a class="nav-link active read" href="contacto.php">Contacto</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <h1 class="text-center" id="registration-title">Regístrate</h1>
    <hr>
    <form class="w-50 m-auto" id="registrationForm" method="POST" action="" aria-labelledby="registration-title">

      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Tu nombre completo" aria-label="Nombre completo" required autocomplete="given-name">
      </div>

      <div class="mb-3">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Tu apellido" aria-label="Apellido completo" required autocomplete="family-name">
      </div>

      <div class="mb-3">
        <label for="birthdate" class="form-label">Fecha de nacimiento</label>
        <input type="date" class="form-control" id="birthdate" name="birthdate" aria-label="Fecha de nacimiento" required>
      </div>

      <div class="mb-3" role="radiogroup" aria-labelledby="sexoLegend">
        <label class="form-label" id="sexoLegend">Sexo</label><br>
        <div class="form-check form-check-inline">
          <input type="radio" class="form-check-input" name="sexo" value="hombre" id="hombre" required>
          <label class="form-check-label" for="hombre">Hombre</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="radio" class="form-check-input" name="sexo" value="mujer" id="mujer">
          <label class="form-check-label" for="mujer">Mujer</label>
        </div>
        <div class="form-check form-check-inline">
          <input type="radio" class="form-check-input" name="sexo" value="otro" id="otro">
          <label class="form-check-label" for="otro">Otro</label>
        </div>
      </div>

      <div class="mb-3">
        <label for="username" class="form-label">Nombre de usuario</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Ejemplo: usuario123" aria-label="Nombre de usuario" required pattern="^[a-zA-Z0-9_.]{3,15}$" autocomplete="username">
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@correo.com" aria-label="Correo electrónico" required autocomplete="email">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Mínimo 6 caracteres" aria-label="Contraseña" required minlength="6" autocomplete="new-password">
        <span id="passwordError" class="text-danger" style="display:none;">La contraseña debe tener al menos 6 caracteres.</span>
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">Repetir contraseña</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repite la contraseña" required autocomplete="new-password">
      </div>

      <div class="mb-3">
        <label for="disability" class="form-label">Tipo de discapacidad (opcional)</label>
        <select class="form-select" id="disability" name="disability" aria-label="Tipo de discapacidad">
          <option value="">No especificar</option>
          <option value="visual">Visual</option>
          <option value="auditiva">Auditiva</option>
          <option value="motriz">Motriz</option>
          <option value="otra">Otra</option>
        </select>
      </div>

      <div class="mb-3" role="group" aria-labelledby="habilidadesLegend">
        <label class="form-label" id="habilidadesLegend">Habilidades/Talentos</label>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="skillMusica" value="musica" name="skills[]">
          <label class="form-check-label" for="skillMusica">Música</label>
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="skillPintura" value="pintura" name="skills[]">
          <label class="form-check-label" for="skillPintura">Pintura</label>
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="skillProgramacion" value="programacion" name="skills[]">
          <label class="form-check-label" for="skillProgramacion">Programación</label>
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="skillDeportes" value="deportes" name="skills[]">
          <label class="form-check-label" for="skillDeportes">Deportes</label>
        </div>
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="skillOtro" value="otro" name="skills[]">
          <label class="form-check-label" for="skillOtro">Otro (especificar abajo)</label>
        </div>
        <input type="text" class="form-control mt-2" id="otherSkill" name="otherSkill" placeholder="Ejemplo: escritura, fotografía..." style="display: none;" aria-label="Otra habilidad">
      </div>

      <div class="mb-3">
        <label for="location" class="form-label">Ubicación (opcional)</label>
        <input type="text" class="form-control" id="location" name="location" placeholder="Ciudad o región" aria-label="Ubicación" autocomplete="address-level2">
      </div>

      <button type="submit" id="btnR" class="text-white mt-3">Registrarse</button>

    </form>
  </div>

  <footer class="text-white mt-5 py-4" role="contentinfo" aria-label="Pie de página de DreamConnect">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold" id="footer-brand">DreamConnect</h5>
                <p class="mb-0">Conectando talento con oportunidades.</p>
            </div>
            <div class="col-md-4 mb-3" role="navigation" aria-labelledby="footer-links-heading">
                <h5 class="fw-bold" id="footer-links-heading">Enlaces útiles</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white text-decoration-none">Inicio</a></li>
                    <li><a href="quienesomos.php" class="text-white text-decoration-none">Quiénes Somos</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Contacto</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3" role="navigation" aria-labelledby="footer-follow-heading">
                <h5 class="fw-bold" id="footer-follow-heading">Síguenos</h5>
                <a href="#" class="text-white me-2 text-decoration-none">Facebook</a>
                <a href="#" class="text-white me-2 text-decoration-none">Twitter</a>
                <a href="#" class="text-white text-decoration-none">Instagram</a>
            </div>
        </div>
        <hr class="border-light">
        <p class="mb-0">&copy; 2025 DreamConnect. Todos los derechos reservados.</p>
    </div>
</footer>
<button id="accessibility-btn" aria-label="Abrir menú de accesibilidad">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 16 16"><path fill="#fff" d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0m0 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1m3.974 4.342a.5.5 0 0 1-.233.596l-.083.036L9 6.86v2.559l.974 2.923a.5.5 0 0 1-.233.596l-.083.036a.5.5 0 0 1-.596-.233l-.036-.083l-1-3L8 9.5l-.026.158l-1 3a.5.5 0 0 1-.97-.228l.022-.088L7 9.416V6.86l-2.658-.886a.5.5 0 0 1 .228-.97l.088.022L7.583 6h.833l2.926-.974a.5.5 0 0 1 .632.316M8 3a1 1 0 1 1 0 2a1 1 0 0 1 0-2"/></svg>
            </button>

            <!-- Modal de accesibilidad -->
            <div id="accessibility-modal" aria-hidden="true">
            <div class="modal-content">
                <h2 class="text">Opciones de accesibilidad</h2>
                <button class="text-white" onclick="accessibility.increaseFont()">Aumentar letra</button>
                <button class="text-white" onclick="accessibility.decreaseFont()">Disminuir letra</button>
                <button class="text-white" onclick="accessibility.toggleGrayscale()">Escala de grises</button>
                <button class="text-white" onclick="accessibility.toggleInvert()">Invertir</button>
                <button class="text-white" onclick="accessibility.reset()">Restablecer</button>
                <button class="text-white" onclick="accessibility.closeModal()">Cerrar</button>
            </div>
        </div>
<script src="accessibility.js"></script>

  <script>
    // Mostrar campo de texto para "Otra habilidad"
    function toggleOtherSkill() {
      const otherSkillCheckbox = document.getElementById('skillOtro');
      const otherSkillInput = document.getElementById('otherSkill');
      if (otherSkillCheckbox.checked) {
        otherSkillInput.style.display = 'block';
        otherSkillInput.required = true;
      } else {
        otherSkillInput.style.display = 'none';
        otherSkillInput.required = false;
        otherSkillInput.value = '';
      }
    }

      // Validación: al menos una habilidad marcada
      document.getElementById('registrationForm').addEventListener('submit', function(e) {
        const skills = document.querySelectorAll('input[name="skills[]"]:checked');
        if (skills.length === 0) {
          e.preventDefault();
          alert('Por favor, selecciona al menos una habilidad o talento.');
        }
      });

      // Evento para mostrar/ocultar el campo "Otra habilidad"
      document.getElementById('skillOtro').addEventListener('change', toggleOtherSkill);

      // Validación: contraseñas iguales
  document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password !== confirmPassword) {
      e.preventDefault();
      alert('Las contraseñas no coinciden.');
      return;
    }

    let spanP = document.getElementById('passwordError');
    let btnR = document.getElementById('btnR');
    btnR.addEventListener('click', ()=>{
        let pass = document.getElementById('password');
        if(pass.length<6){
            spanP.style="display: block"
        }
    })
   


    // Validación de al menos una habilidad
    const skills = document.querySelectorAll('input[name="skills[]"]:checked');
    if (skills.length === 0) {
      e.preventDefault();
      alert('Por favor, selecciona al menos una habilidad o talento.');
    }
  });

  </script>
  

</body>
</html>