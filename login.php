<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inmobiliaria PNK</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<script>
function validar() {
    var email = document.getElementById("fname").value.trim();
    var password = document.getElementById("clave").value.trim();

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var passwordRegex = /^(?=.{7,})(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).*$/;

    if (!emailRegex.test(email)) {
        Swal.fire({
            icon: 'error',
            title: 'Correo electrónico inválido',
            text: 'Por favor ingresa un correo electrónico válido.',
            confirmButtonColor: '#007BFF'
        });
        return false;
    }

    if (!passwordRegex.test(password)) {
        Swal.fire({
            icon: 'error',
            title: 'Contraseña inválida',
            text: 'La contraseña debe tener más de 6 caracteres y al menos un carácter especial.',
            confirmButtonColor: '#007BFF'
        });
        return false;
    }

    return true;
}
</script>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a class="brand" href="index.php">Inmobiliaria PNK</a>
      <nav class="main-nav">
        <a href="index.php">Inicio</a>
      </nav>
    </div>
  </header>

  <section class="container section-card auth-page">
    <div class="auth-panel">
      <h1>Ingreso a la plataforma</h1>
      <p>Accede como administrador, gestor o propietario.</p>
      <form class="form-grid auth-form" action="captura.php" method="POST" onsubmit="return validar()">
        <label>Correo electrónico
          <input type="email" name="frmusuario" id="fname" required>
        </label>
        <label>Contraseña
          <input type="password" name="frmclave" id="clave" required minlength="6">
        </label>
        <button type="submit">Ingresar</button>
      </form>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>Inmobiliaria PNK</h3>
        <p>Plataforma inmobiliaria para la Región de Coquimbo.</p>
      </div>
      <div>
      </div>
    </div>
  </footer>
</body>
</html>




