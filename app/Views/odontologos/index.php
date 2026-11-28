<?php use App\Core\Vista; ?>

<h1 class="h4 mb-3">
    Gestión de Odontólogos
</h1>

<a
    href="/odontologos/nuevo"
    class="btn btn-success mb-3">

    Nuevo Odontólogo

</a>


<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Especialidad</th>
            <th>Estado</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($odontologos as $o): ?>

        <tr>
            <td><?= (int)$o['id'] ?></td>

            <td><?= Vista::e($o['nombres']) ?></td>

            <td><?= Vista::e($o['apellidos']) ?></td>

            <td><?= Vista::e($o['especialidad']) ?></td>

            <td>
                <?= $o['activo'] ? 'Activo' : 'Inactivo' ?>
            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>
</table>
