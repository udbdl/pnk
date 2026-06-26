<?php
include("setup/config.php");
include("setup/auth.php");

// Permitir acceso público a la galería (sin login)
// requerirLogin();
// asegurar_esquema_roles();

$con = conectar();
// Si hay sesión iniciada, usamos id/rol; si no, acceso público (solo lectura)
$currentUserId = 0;
$currentRole = null;
if (isset($_SESSION['id'])) {
    $currentUserId = idUsuarioActual();
    $currentRole = rolActual();
}

$idprop = isset($_GET['idprop']) ? intval($_GET['idprop']) : 0;
if ($idprop <= 0) {
    header("Location: frm_propiedades.php");
    exit;
}

// Verificar que el usuario tenga acceso a esta propiedad
$resProp = mysqli_query($con, "SELECT * FROM propiedades WHERE idprop=$idprop");
$propiedad = mysqli_fetch_assoc($resProp);

if (!$propiedad) {
    header("Location: frm_propiedades.php");
    exit;
}

// Acceso público: solo se habilita panel de administración si hay sesión
$canManage = false;
if ($currentUserId > 0) {
    if (puedeVerTodasLasPropiedades() || intval($propiedad['idpropietario']) === $currentUserId) {
        $canManage = true;
    }
}

// Nota: lectura pública (galería) no está restringida por propietario para mostrar fotos.

// Obtener todas las fotos de la propiedad
$resFotos = mysqli_query($con, "SELECT * FROM fotospropiedades WHERE idprop=$idprop ORDER BY principal DESC, idfoto ASC");
$fotos = [];
while ($f = mysqli_fetch_assoc($resFotos)) {
    $fotos[] = $f;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería — <?php echo htmlspecialchars($propiedad['titulo'] ?? 'Propiedad'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }

        /* —— Cabecera info propiedad —— */
        .prop-header {
            background: #212529;
            color: #fff;
            padding: 1.4rem 1.8rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .prop-header .badge-tipo {
            font-size: .75rem;
            padding: .35em .75em;
            border-radius: 20px;
            background: #0d6efd;
            color: #fff;
            margin-bottom: .5rem;
            display: inline-block;
        }
        .prop-header h2 { font-size: 1.4rem; margin-bottom: .3rem; }
        .prop-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #28a745;
        }
        .prop-desc {
            color: #ced4da;
            font-size: .95rem;
            margin-top: .5rem;
        }

        /* —— Carrusel principal —— */
        .carousel-inner img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* —— Tiras de miniaturas —— */
        .thumb-strip {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
        }
        .thumb-strip .thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color .2s;
        }
        .thumb-strip .thumb:hover,
        .thumb-strip .thumb.active {
            border-color: #0d6efd;
        }

        /* —— Cards de fotos individuales (panel admin) —— */
        .foto-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
        }
        .foto-card .badge-principal {
            background: #ffc107;
            color: #000;
            font-size: .7rem;
            padding: .2em .6em;
            border-radius: 10px;
        }
        .foto-card .badge-estado-ok  { background: #198754; color: #fff; font-size:.7rem; padding:.2em .6em; border-radius:10px; }
        .foto-card .badge-estado-off { background: #dc3545; color: #fff; font-size:.7rem; padding:.2em .6em; border-radius:10px; }

        .no-fotos {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3 mb-3">
    <span class="navbar-brand"><i class="bi bi-images"></i> Galería de Propiedad</span>
    <div class="ms-auto">
        <a href="frm_propiedades.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Volver a propiedades
        </a>
    </div>
</nav>

<div class="container pb-5">

    <!-- ===== INFO DE LA PROPIEDAD ===== -->
    <div class="prop-header">
        <span class="badge-tipo"><?php echo htmlspecialchars($propiedad['tipo'] ?? ''); ?></span>
        <h2><?php echo htmlspecialchars($propiedad['titulo'] ?? ''); ?></h2>
        <div class="prop-price">
            <i class="bi bi-tag-fill me-1"></i>
            <?php
                $precio = $propiedad['precio'] ?? '';
                // Si es numérico formatea con puntos de miles
                if (is_numeric($precio)) {
                    echo '$ ' . number_format((float)$precio, 0, ',', '.');
                } else {
                    echo htmlspecialchars($precio);
                }
            ?>
        </div>
        <?php if (!empty($propiedad['descripcion'])): ?>
        <p class="prop-desc">
            <i class="bi bi-card-text me-1"></i>
            <?php echo nl2br(htmlspecialchars($propiedad['descripcion'])); ?>
        </p>
        <?php endif; ?>
        <div class="mt-2">
            <span class="badge <?php echo $propiedad['estado'] == 1 ? 'bg-success' : 'bg-danger'; ?>">
                <?php echo $propiedad['estado'] == 1 ? 'Activa' : 'Inactiva'; ?>
            </span>
        </div>
    </div>
    <!-- ===== FIN INFO ===== -->

    <?php if (empty($fotos)): ?>
    <div class="card no-fotos">
        <i class="bi bi-camera-slash" style="font-size:3rem;"></i>
        <p class="mt-3">Esta propiedad aún no tiene fotografías.</p>
        <?php if ($canManage): ?>
        <a href="frm_propiedades.php?id=<?php echo $idprop; ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-upload"></i> Subir fotografía
        </a>
        <?php endif; ?>
    </div>
    <?php else: ?>

    <!-- ===== CARRUSEL BOOTSTRAP ===== -->
    <div class="card shadow p-3 mb-4">
        <div id="carruselGaleria" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach ($fotos as $i => $f): ?>
                <button type="button"
                        data-bs-target="#carruselGaleria"
                        data-bs-slide-to="<?php echo $i; ?>"
                        <?php echo $i === 0 ? 'class="active" aria-current="true"' : ''; ?>
                        aria-label="Foto <?php echo $i+1; ?>">
                </button>
                <?php endforeach; ?>
            </div>

            <div class="carousel-inner">
                <?php foreach ($fotos as $i => $f): ?>
                <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                    <img src="img/<?php echo htmlspecialchars($f['nombrefoto']); ?>"
                         alt="Foto <?php echo $i+1; ?> de <?php echo htmlspecialchars($propiedad['titulo'] ?? ''); ?>">
                    <?php if ($f['principal'] == 1): ?>
                    <div class="carousel-caption d-none d-md-block">
                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Imagen principal</span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carruselGaleria" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carruselGaleria" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Miniaturas clicables sincronizadas con el carrusel -->
        <div class="thumb-strip mt-3">
            <?php foreach ($fotos as $i => $f): ?>
            <img src="img/<?php echo htmlspecialchars($f['nombrefoto']); ?>"
                 class="thumb <?php echo $i === 0 ? 'active' : ''; ?>"
                 data-slide="<?php echo $i; ?>"
                 alt="Miniatura <?php echo $i+1; ?>">
            <?php endforeach; ?>
        </div>
    </div>
    <!-- ===== FIN CARRUSEL ===== -->

    <!-- ===== PANEL DE ADMINISTRACIÓN DE FOTOS ===== -->
    <?php if ($canManage): ?>
    <div class="card shadow p-3">
        <h5 class="mb-3"><i class="bi bi-gear"></i> Administrar fotografías</h5>
        <div class="row g-3">
            <?php foreach ($fotos as $f): ?>
            <div class="col-6 col-md-3">
                <div class="card foto-card h-100">
                    <img src="img/<?php echo htmlspecialchars($f['nombrefoto']); ?>"
                         alt="Foto propiedad">
                    <div class="card-body p-2">
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <?php if ($f['principal'] == 1): ?>
                                <span class="badge-principal"><i class="bi bi-star-fill"></i> Principal</span>
                            <?php else: ?>
                                <a href="crud_galeria.php?principal=1&idfoto=<?php echo $f['idfoto']; ?>&idprop=<?php echo $idprop; ?>"
                                   class="btn btn-xs btn-outline-warning btn-sm py-0 px-1"
                                   title="Marcar como principal"
                                   onclick="return confirm('¿Marcar esta foto como principal?')">
                                    <i class="bi bi-star"></i> Principal
                                </a>
                            <?php endif; ?>

                            <?php if ($f['estado'] == 1): ?>
                                <span class="badge-estado-ok"><i class="bi bi-eye"></i> Activa</span>
                                <a href="crud_galeria.php?estado=0&idfoto=<?php echo $f['idfoto']; ?>&idprop=<?php echo $idprop; ?>"
                                   class="btn btn-xs btn-outline-secondary btn-sm py-0 px-1"
                                   title="Desactivar foto">
                                    <i class="bi bi-eye-slash"></i>
                                </a>
                            <?php else: ?>
                                <span class="badge-estado-off"><i class="bi bi-eye-slash"></i> Inactiva</span>
                                <a href="crud_galeria.php?estado=1&idfoto=<?php echo $f['idfoto']; ?>&idprop=<?php echo $idprop; ?>"
                                   class="btn btn-xs btn-outline-success btn-sm py-0 px-1"
                                   title="Activar foto">
                                    <i class="bi bi-eye"></i>
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Botón eliminar foto -->
                        <a href="crud_galeria.php?eliminar=1&idfoto=<?php echo $f['idfoto']; ?>&idprop=<?php echo $idprop; ?>"
                           class="btn btn-danger btn-sm w-100 py-0"
                           onclick="return confirm('¿Eliminar esta fotografía? Esta acción no se puede deshacer.')">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Subir más fotos (hasta 10 en total) -->
        <?php $totalFotos = count($fotos); ?>
        <?php if ($totalFotos < 10): ?>
        <hr>
        <h6 class="mt-2"><i class="bi bi-upload"></i> Subir más fotografías
            <small class="text-muted">(<?php echo $totalFotos; ?>/10 subidas)</small>
        </h6>
        <form action="crud_subir_fotos_propiedad.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="idprop" value="<?php echo $idprop; ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <input type="file" name="fotos[]" class="form-control" multiple
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           id="inputFotos">
                    <small class="text-muted">JPG, JPEG, PNG o WEBP · Máx 10 MB por archivo · Puedes subir hasta <?php echo 10 - $totalFotos; ?> foto(s) más.</small>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cloud-upload"></i> Subir
                    </button>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="alert alert-info mt-3 mb-0">
            <i class="bi bi-info-circle"></i> Se ha alcanzado el límite de 10 fotografías por propiedad.
            Elimina alguna para poder subir más.
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <!-- ===== FIN PANEL ADMIN ===== -->

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sincronizar miniaturas con el carrusel
const carrusel = document.getElementById('carruselGaleria');
const thumbs   = document.querySelectorAll('.thumb');

if (carrusel) {
    const bsCarousel = bootstrap.Carousel.getOrCreateInstance(carrusel);

    // Clic en miniatura → mueve el carrusel
    thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            bsCarousel.to(parseInt(this.dataset.slide));
        });
    });

    // Carrusel se mueve → resalta miniatura activa
    carrusel.addEventListener('slid.bs.carousel', function(e) {
        thumbs.forEach(function(t) { t.classList.remove('active'); });
        if (thumbs[e.to]) thumbs[e.to].classList.add('active');
    });
}

// Validar extensión en el input de subida adicional
const inputFotos = document.getElementById('inputFotos');
if (inputFotos) {
    inputFotos.addEventListener('change', function() {
        const allowed = ['jpg','jpeg','png','webp'];
        let invalid = [];
        for (let f of this.files) {
            const ext = f.name.split('.').pop().toLowerCase();
            if (!allowed.includes(ext)) invalid.push(f.name);
        }
        if (invalid.length > 0) {
            alert('Archivo(s) no permitido(s): ' + invalid.join(', ') + '\nSolo se aceptan JPG, JPEG, PNG o WEBP.');
            this.value = '';
        }
    });
}
</script>
</body>
</html>
