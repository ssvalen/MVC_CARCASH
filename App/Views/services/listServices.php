<!-- Botón para abrir el modal de agregar servicio -->
<div class="text-end mb-3">
    <button class="btn btn-success" onclick="openServiceModal()">Agregar Servicio</button>
</div>

<!-- Modal único para agregar/editar servicio -->
<div class="modal fade" id="serviceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="serviceForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="serviceModalTitle">Agregar Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="serviceId">
                    <div class="mb-3">
                        <label for="serviceName" class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="name" id="serviceName" required>
                    </div>
                    <div class="mb-3">
                        <label for="serviceDescription" class="form-label">Descripción</label>
                        <textarea class="form-control" name="description" id="serviceDescription" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="servicePrice" class="form-label">Precio</label>
                        <input type="number" class="form-control" name="price" id="servicePrice" step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Contenedor de alertas -->
<div id="alertContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1055;"></div>

<!-- Lista de servicios -->
<div class="row">
    <?php if (!empty($data['services'])): ?>
        <?php foreach ($data['services'] as $service): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary"><?= htmlspecialchars($service->getName()) ?></h5>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars($service->getDescription()) ?></p>
                        <p class="fw-bold text-success">Q <?= number_format($service->getPrice(), 2) ?></p>
                        <div class="mt-auto d-flex justify-content-between">
                            <button class="btn btn-warning btn-sm" onclick="openServiceModal(<?= $service->getId() ?>)">Editar</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteService(<?= $service->getId() ?>)">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center text-muted">No hay servicios disponibles.</p>
    <?php endif; ?>
</div>


<script>
    function openServiceModal(id = null) {
        if (id) {
            // Editar servicio
            $.getJSON('index.php?route=services/get/' + id, function(data) {
                if (data) {
                    $('#serviceModalTitle').text('Editar Servicio');
                    $('#serviceId').val(data.id);
                    $('#serviceName').val(data.name);
                    $('#serviceDescription').val(data.description);
                    $('#servicePrice').val(data.price);
                    $('#serviceModal').modal('show');
                } else {
                    showAlert('Servicio no encontrado', 'danger');
                }
            }).fail(function() {
                showAlert('Error al cargar el servicio', 'danger');
            });
        } else {
            // Agregar servicio
            $('#serviceModalTitle').text('Agregar Servicio');
            $('#serviceForm')[0].reset();
            $('#serviceId').val('');
            $('#serviceModal').modal('show');
        }
    }

    $('#serviceForm').submit(function(e) {
        e.preventDefault();

        const id = $('#serviceId').val();
        const url = id ? 'index.php?route=services/update/' + id : 'index.php?route=services/create';

        const data = {
            name: $('#serviceName').val(),
            description: $('#serviceDescription').val(),
            price: parseFloat($('#servicePrice').val())
        };

        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                $('#serviceModal').modal('hide');
                showAlert(response.message, response.success ? 'success' : 'danger');
                if (response.success) location.reload();
            },
            error: function() {
                showAlert('Error al procesar la solicitud', 'danger');
            }
        });
    });

    function deleteService(id) {
        if (!confirm('¿Seguro que deseas eliminar este servicio?')) return;

        $.post('index.php?route=services/delete/' + id, {}, function(response) {
            showAlert(response.message, response.success ? 'success' : 'danger');
            if (response.success) location.reload();
        }, 'json').fail(function() {
            showAlert('Error al eliminar el servicio', 'danger');
        });
    }

    function showAlert(message, type = 'success') {
        const html = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
        $('#alertContainer').html(html);
    }
</script>
