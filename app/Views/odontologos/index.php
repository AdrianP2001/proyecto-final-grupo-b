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
            <th>Acciones</th>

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
            <td>

            <a
                href="/odontologos/editar?id=<?= (int)$o['id'] ?>"
                class="btn btn-warning btn-sm">

                Editar

            </a>

            <?php if ($o['activo']): ?>

<form
    method="post"
    action="/odontologos/desactivar"
    style="display:inline;">

    <?= App\Core\Csrf::campo() ?>

    <input
        type="hidden"
        name="id"
        value="<?= (int)$o['id'] ?>">

    <button
        class="btn btn-danger btn-sm">

        Desactivar

    </button>

</form>

<?php else: ?>

<form
    method="post"
    action="/odontologos/activar"
    style="display:inline;">

    <?= App\Core\Csrf::campo() ?>

    <input
        type="hidden"
        name="id"
        value="<?= (int)$o['id'] ?>">

    <button
        class="btn btn-success btn-sm">

        Activar

    </button>

</form>

<?php endif; ?>


            </td>


        </tr>

    <?php endforeach; ?>

    </tbody>
</table>
