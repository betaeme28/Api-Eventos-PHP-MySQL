<?php
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "http://localhost/apieventos/getclientes.php",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CUSTOMREQUEST => "GET",
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
    exit(1);
}

$object = json_decode($response);
?>

<!-- Modal: Nuevo Cliente -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Agregar nuevo cliente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formnew">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="col-form-label">Nombres:</label>
                        <input type="text" class="form-control" name="nombres" required>
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Apellidos:</label>
                        <input type="text" class="form-control" name="apellidos" required>
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Teléfono:</label>
                        <input type="text" class="form-control" name="telefono" required>
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Correo:</label>
                        <input type="email" class="form-control" name="correo" required>
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Dirección:</label>
                        <input type="text" class="form-control" name="direccion" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Editar Cliente -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Editar cliente</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formedit">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label class="col-form-label">Nombres:</label>
                        <input type="text" class="form-control" id="edit_nombres" name="nombres">
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Apellidos:</label>
                        <input type="text" class="form-control" id="edit_apellidos" name="apellidos">
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Teléfono:</label>
                        <input type="text" class="form-control" id="edit_telefono" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Correo:</label>
                        <input type="email" class="form-control" id="edit_correo" name="correo">
                    </div>
                    <div class="mb-3">
                        <label class="col-form-label">Dirección:</label>
                        <input type="text" class="form-control" id="edit_direccion" name="direccion">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabla -->
<table id="clientesTable" class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($object as $reg) { ?>
            <tr>
                <td><?= $reg->id ?></td>
                <td><?= $reg->nombres . " " . $reg->apellidos ?></td>
                <td><?= $reg->telefono ?></td>
                <td><?= $reg->correo ?></td>
                <td><?= $reg->direccion ?></td>
                <td>
                    <button type="button" class="btn btn-primary btn-sm"
                        onclick="Editar('<?= $reg->id ?>','<?= $reg->nombres ?>','<?= $reg->apellidos ?>','<?= $reg->telefono ?>','<?= $reg->correo ?>','<?= $reg->direccion ?>')">
                        Editar
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="Eliminar(<?= $reg->id ?>)">
                        Eliminar
                    </button>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
    // DataTable
    $(document).ready(function() {
        $('#clientesTable').DataTable();
    });

    // Nuevo Cliente
    $('#formnew').submit(function(event) {
        event.preventDefault();
        var parametros = $(this).serialize();
        $.ajax({
            type: "POST",
            url: "http://localhost/apieventos/save.php",
            data: parametros,
            success: function() {
                Swal.fire("Éxito", "Cliente agregado correctamente", "success").then(() => {
                    location.reload();
                });
            },
            error: function() {
                Swal.fire("Error", "No se pudo guardar el cliente", "error");
            }
        });
    });

    // Editar Cliente (cargar datos en modal)
    function Editar(id, nombres, apellidos, telefono, correo, direccion) {
        $('#edit_id').val(id);
        $('#edit_nombres').val(nombres);
        $('#edit_apellidos').val(apellidos);
        $('#edit_telefono').val(telefono);
        $('#edit_correo').val(correo);
        $('#edit_direccion').val(direccion);
        $('#editModal').modal('show');
    }

    // Guardar cambios en edición
    $('#formedit').submit(function(event) {
        event.preventDefault();
        var parametros = $(this).serialize();
        $.ajax({
            type: "POST", // puedes usar PUT si tu API lo requiere
            url: "http://localhost/apieventos/update.php",
            data: parametros,
            success: function() {
                Swal.fire("Actualizado", "Cliente editado correctamente", "success").then(() => {
                    location.reload();
                });
            },
            error: function() {
                Swal.fire("Error", "No se pudo actualizar", "error");
            }
        });
    });

    // Eliminar Cliente
    function Eliminar(idcliente) {
        Swal.fire({
            title: "¿Eliminar?",
            text: "¿Seguro que desea eliminar el cliente con ID: " + idcliente + "?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: "http://localhost/apieventos/delete.php",
                    data: JSON.stringify({
                        id: idcliente
                    }),
                    contentType: "application/json",
                    success: function() {
                        Swal.fire("Eliminado", "El cliente fue eliminado", "success").then(() => {
                            location.reload();
                        });
                    },
                    error: function() {
                        Swal.fire("Error", "No se pudo eliminar", "error");
                    }
                });
            }
        });
    }
</script>

<script>
    $('#exampleModal').on('shown.bs.modal', function() {
        $('#exampleModal input[name="nombres"]').trigger('focus');
    });
    $('#editModal').on('shown.bs.modal', function() {
        $('#editModal input[name="nombres"]').trigger('focus');
    });
</script>