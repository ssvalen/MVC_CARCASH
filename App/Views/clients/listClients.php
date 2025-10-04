<div class="container mt-5">
    <h1 class="text-center mb-4">Gestión de Clientes</h1>

    <!-- Botón agregar -->
    <div class="mb-3 text-end">
        <button class="btn btn-success" id="btnAddClient">Agregar Cliente</button>
    </div>

    <!-- Buscador de clientes -->
    <div class="mb-3">
        <input type="text" class="form-control" id="clientSearch" placeholder="Buscar cliente por nombre...">
    </div>

    <!-- Tabla responsiva -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center" id="clientsTable">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($clients)): ?>
                    <?php foreach ($clients as $client): ?>
                        <tr data-id="<?= $client->getId() ?>">
                            <td><?= $client->getId() ?></td>
                            <td><?= htmlspecialchars($client->getName()) ?></td>
                            <td><?= htmlspecialchars($client->getEmail()) ?></td>
                            <td><?= htmlspecialchars($client->getAddress()) ?></td>
                            <td>
                                <a href="?route=orders/create&client_id=<?= $client->getId() ?>" class="btn btn-info btn-sm">Crear orden de compra</a>
                                <button class="btn btn-primary btn-sm btnEdit">Editar</button>
                                <button class="btn btn-danger btn-sm btnDelete">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-muted">No hay clientes disponibles</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Bootstrap -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center" id="pagination"></ul>
    </nav>
</div>

<!-- Modal Agregar/Editar -->
<div class="modal fade" id="clientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="clientForm">
                <div class="modal-header">
                    <h5 class="modal-title">Cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="clientId" name="id">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="module">
    import ClientsManager from './js/modules/clients/ClientsManager.js';
    new ClientsManager({
        tableId: "#clientsTable",
        addBtnId: "#btnAddClient",
        modalId: "#clientModal",
        formId: "#clientForm",
        paginationId: "#pagination",
        searchInputId: "#clientSearch",
        endpoints: routesConfig.clients
    });
</script>
