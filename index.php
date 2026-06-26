<?php include("setup/config.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inmobiliaria PNK</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .filter-bar { background:#fff; border:0.5px solid #e0e0e0; border-radius:12px; padding:1rem 1.25rem; margin-bottom:1.5rem; }
    .property-card { border:0.5px solid #e0e0e0; border-radius:12px; overflow:hidden; background:#fff; display:flex; flex-direction:column; }
    .property-card img.card-image { width:100%; height:180px; object-fit:cover; }
    .card-body { padding:1rem; flex:1; }
    .card-footer-custom { padding:0.75rem 1rem; border-top:0.5px solid #f0f0f0; }
    .badge-tipo { font-size:11px; padding:3px 10px; border-radius:20px; }
    .cards-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:1rem; }
    #no-results { display:none; text-align:center; padding:3rem; color:#888; }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <div class="brand-wrap">
        <a class="brand" href="index.php">Inmobiliaria PNK</a>
        <span class="tagline">Inmuebles en la Región de Coquimbo</span>
      </div>
      <nav class="main-nav">
        <a href="login.php">Login</a>
      </nav>
    </div>
  </header>

  <section class="hero section-banner">
    <div class="container hero-grid">
      <div class="hero-copy">
        <h1>Encuentra o publica tu propiedad en Coquimbo con apoyo de gestores freelance</h1>
        <p>Plataforma directa para propietarios, gestores inmobiliarios y administradores.</p>
        <div class="hero-actions">
          <a class="button" href="login.php">Ingresar a la plataforma</a>
        </div>
      </div>
    </div>
  </section>

<?php
  $con = conectar();

  // Obtener comunas y sectores únicos para los selectores
  $resComunas = mysqli_query($con, "SELECT DISTINCT comuna FROM propiedades WHERE estado=1 AND comuna IS NOT NULL AND comuna<>'' ORDER BY comuna");
  $resSectores = mysqli_query($con, "SELECT DISTINCT sector FROM propiedades WHERE estado=1 AND sector IS NOT NULL AND sector<>'' ORDER BY sector");

  // Traer todas las propiedades activas con su foto principal
  $sqlProps = "SELECT p.*, f.nombrefoto AS foto_principal
               FROM propiedades p
               LEFT JOIN fotospropiedades f ON f.idprop=p.idprop AND f.principal=1
               WHERE p.estado=1
               ORDER BY p.idprop DESC";
  $resultProps = mysqli_query($con, $sqlProps);
  $propiedades = [];
  while($row = mysqli_fetch_assoc($resultProps)) $propiedades[] = $row;
?>

  <section class="container section-card featured-section" style="margin-top:2rem;">
    <div class="section-header">
      <h2>Propiedades disponibles</h2>
      <p>Usa los filtros para encontrar lo que buscas.</p>
    </div>

    <!-- BARRA DE FILTROS -->
    <div class="filter-bar">
      <div class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="form-label" style="font-size:13px;color:#666;">Tipo de propiedad</label>
          <select id="filtro-tipo" class="form-select form-select-sm">
            <option value="">Todos los tipos</option>
            <option value="Casa">Casa</option>
            <option value="Departamento">Departamento</option>
            <option value="Terreno">Terreno</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label" style="font-size:13px;color:#666;">Comuna</label>
          <select id="filtro-comuna" class="form-select form-select-sm">
            <option value="">Todas las comunas</option>
            <?php while($c = mysqli_fetch_assoc($resComunas)): ?>
            <option value="<?php echo htmlspecialchars($c['comuna']); ?>"><?php echo htmlspecialchars($c['comuna']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label" style="font-size:13px;color:#666;">Sector</label>
          <select id="filtro-sector" class="form-select form-select-sm">
            <option value="">Todos los sectores</option>
            <?php while($s = mysqli_fetch_assoc($resSectores)): ?>
            <option value="<?php echo htmlspecialchars($s['sector']); ?>"><?php echo htmlspecialchars($s['sector']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <button class="btn btn-outline-secondary btn-sm w-100" onclick="limpiarFiltros()">Limpiar filtros</button>
        </div>
      </div>
      <div class="mt-2" style="font-size:12px;color:#888;">
        Mostrando <span id="contador"><?php echo count($propiedades); ?></span> propiedad(es)
      </div>
    </div>
    <!-- FIN FILTROS -->

    <div class="cards-grid" id="grilla-propiedades">
      <?php foreach($propiedades as $prop):
        $foto = $prop['foto_principal'] ? 'img/'.$prop['foto_principal'] : 'img/void.jpg';
        $tipo = $prop['tipo'] ?? '';
        $colorBadge = $tipo === 'Casa' ? 'bg-primary' : ($tipo === 'Departamento' ? 'bg-info text-dark' : 'bg-warning text-dark');
      ?>
      <article class="property-card"
               data-tipo="<?php echo htmlspecialchars($tipo); ?>"
               data-comuna="<?php echo htmlspecialchars($prop['comuna'] ?? ''); ?>"
               data-sector="<?php echo htmlspecialchars($prop['sector'] ?? ''); ?>">
        <img src="<?php echo htmlspecialchars($foto); ?>"
             alt="<?php echo htmlspecialchars($prop['titulo'] ?? 'Propiedad'); ?>"
             class="card-image">
        <div class="card-body">
          <span class="badge <?php echo $colorBadge; ?> badge-tipo mb-1"><?php echo htmlspecialchars($tipo); ?></span>
          <h3 style="font-size:15px;margin:4px 0 4px;"><?php echo htmlspecialchars($prop['titulo'] ?? ''); ?></h3>
          <?php if(!empty($prop['comuna'])): ?>
          <p style="font-size:12px;color:#888;margin-bottom:4px;">
            📍 <?php echo htmlspecialchars($prop['comuna']); ?><?php if(!empty($prop['sector'])): ?>, <?php echo htmlspecialchars($prop['sector']); ?><?php endif; ?>
          </p>
          <?php endif; ?>
          <?php if(!empty($prop['dormitorios']) || !empty($prop['banios'])): ?>
          <p style="font-size:12px;color:#555;margin-bottom:4px;">
            <?php if(!empty($prop['dormitorios'])): ?>🛏 <?php echo $prop['dormitorios']; ?> dorm. &nbsp;<?php endif; ?>
            <?php if(!empty($prop['banios'])): ?>🚿 <?php echo $prop['banios']; ?> baños<?php endif; ?>
          </p>
          <?php endif; ?>
          <div style="font-weight:500;color:#1a7a3c;font-size:14px;margin-top:6px;">
            <?php
              $precio = $prop['precio'] ?? '';
              echo is_numeric($precio) ? '$ '.number_format((float)$precio,0,',','.') : htmlspecialchars($precio);
            ?>
          </div>
        </div>
        <div class="card-footer-custom">
          <a class="btn btn-sm btn-outline-primary w-100"
             href="frm_galeria2.php?idprop=<?php echo (int)$prop['idprop']; ?>">Ver detalle</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div id="no-results">
      <p style="font-size:1.1rem;">No se encontraron propiedades con esos filtros.</p>
      <button class="btn btn-outline-secondary btn-sm" onclick="limpiarFiltros()">Ver todas</button>
    </div>
  </section>

  <section class="container section-card info-section">
    <div class="info-grid">
      <div>
        <h2>Servicios para tu propiedad</h2>
        <p>Publica avisos, solicita visitas, gestiona la venta y habilita a gestores freelance para captar clientes.</p>
      </div>
      <div class="info-list">
        <div><strong>Propietarios</strong> pueden ingresar y administrar sus propiedades.</div>
        <div><strong>Administrador</strong> puede habilitar cuentas y publicar avisos.</div>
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
        <h4>Enlaces</h4>
        <a href="login.php">Login</a>
      </div>
    </div>
  </footer>

<script>
function aplicarFiltros() {
  var tipo   = document.getElementById('filtro-tipo').value.toLowerCase().trim();
  var comuna = document.getElementById('filtro-comuna').value.toLowerCase().trim();
  var sector = document.getElementById('filtro-sector').value.toLowerCase().trim();

  var cards = document.querySelectorAll('#grilla-propiedades .property-card');
  var visibles = 0;

  cards.forEach(function(card) {
    var cTipo   = (card.dataset.tipo   || '').toLowerCase();
    var cComuna = (card.dataset.comuna || '').toLowerCase();
    var cSector = (card.dataset.sector || '').toLowerCase();

    var ok = (!tipo   || cTipo   === tipo)   &&
             (!comuna || cComuna === comuna)  &&
             (!sector || cSector === sector);

    card.style.display = ok ? '' : 'none';
    if (ok) visibles++;
  });

  document.getElementById('contador').textContent = visibles;
  document.getElementById('no-results').style.display = visibles === 0 ? 'block' : 'none';
}

function limpiarFiltros() {
  document.getElementById('filtro-tipo').value   = '';
  document.getElementById('filtro-comuna').value = '';
  document.getElementById('filtro-sector').value = '';
  aplicarFiltros();
}

document.getElementById('filtro-tipo').addEventListener('change', aplicarFiltros);
document.getElementById('filtro-comuna').addEventListener('change', aplicarFiltros);
document.getElementById('filtro-sector').addEventListener('change', aplicarFiltros);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



