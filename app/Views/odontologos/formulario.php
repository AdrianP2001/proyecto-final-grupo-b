<?php

use App\Core\Csrf;
use App\Core\Vista;

?>

<h1 class="h4 mb-4">
    Nuevo Odontólogo
</h1>

<?php if (!empty($error)): ?>

<div class="alert alert-danger">
    <?= Vista::e($error) ?>
</div>

<?php endif; ?>

<form method="post" action="/odontologos/guardar">

    <?= Csrf::campo() ?>

    <div class="mb-3">

        <label class="form-label">
            Nombres
        </label>

        <input
            type="text"
            name="nombres"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Apellidos
        </label>

        <input
            type="text"
            name="apellidos"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">
            Especialidad
        </label>

        <input
            type="text"
            name="especialidad"
            class="form-control"
            required>

    </div>

    <button class="btn btn-success">
        Guardar
    </button>

    <a
        href="/odontologos"
        class="btn btn-secondary">
        Cancelar
    </a>

</form>