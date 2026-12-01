<?php use App\Core\Vista; use App\Core\Csrf;  /* Archivo: app/Views/auth/login.php | Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software) | Descripcion: Vista del formulario de inicio de sesion con Bootstrap; incluye el campo oculto de token CSRF. */ ?>
<div class="row justify-content-center">
  <div class="col-md-5 col-lg-4">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">Iniciar sesión</h1>
        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><?= Vista::e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="/login" autocomplete="off">
          <?= Csrf::campo() ?>
          <div class="mb-3">
            <label class="form-label" for="usuario">Usuario</label>
            <input class="form-control" id="usuario" name="usuario" maxlength="50" required autofocus
                   value="<?= Vista::e($nombre) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label" for="clave">Clave</label>
            <input class="form-control" id="clave" name="clave" type="password" required>
          </div>
          <button class="btn btn-primary w-100">Ingresar</button>
        </form>
      </div>
    </div>
  </div>
</div>
