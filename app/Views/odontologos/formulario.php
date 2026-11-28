<?php

use App\Core\Csrf;
use App\Core\Vista;

$editando = $odontologo !== null;

?>

<h1 class="h4 mb-4">

    <?= $editando
        ? 'Editar Odontólogo'
        : 'Nuevo Odontólogo' ?>

</h1>

<?php if (!empty($error)): ?>

<div class="alert alert-danger">

    <?= Vista::e($error) ?>

</div>

<?php endif; ?>

<form
    method="post"
    action="<?= $editando
        ? '/odontologos/actualizar'
        : '/odontologos/guardar' ?>">

    <?= Csrf::campo() ?>

    <?php if ($editando): ?>

        <input
            type="hidden"
            name="id"
            value="<?= (int)$odontologo['id'] ?>">

    <?php endif; ?>

    <div class="mb-3">

        <label class="form-label">
            Nombres
        </label>

        <input
            type="text"
            name="nombres"
            class="form-control"
            required
            value="<?= Vista::e($odontologo['nombres'] ?? '') ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Apellidos
        </label>

        <input
            type="text"
            name="apellidos"
            class="form-control"
            required
            value="<?= Vista::e($odontologo['apellidos'] ?? '') ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">
            Especialidad
        </label>

        <input
            type="text"
            name="especialidad"
            class="form-control"
            required
            value="<?= Vista::e($odontologo['especialidad'] ?? '') ?>">

    </div>

    <button class="btn btn-success">

        <?= $editando
            ? 'Actualizar'
            : 'Guardar' ?>

    </button>

    <a
        href="/odontologos"
        class="btn btn-secondary">

        Cancelar

    </a>

</form>