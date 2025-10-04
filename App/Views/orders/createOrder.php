<div class="container mt-5">
    <h1 class="text-center mb-4">Crear Orden</h1>

    <!-- Paso 1: Selección de cliente -->
    <div id="step1">
        <h4>Seleccione un Cliente</h4>

        <!-- Buscador de clientes -->
        <div class="mb-3">
            <input type="text" id="clientSearch" class="form-control" placeholder="Buscar cliente por nombre...">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center" id="clientsTable">
                <thead class="table-dark">
                    <tr>
                        <th>Seleccionar</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Dirección</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr data-id="<?= $client->getId() ?>">
                            <td><input type="radio" name="selectedClient" value="<?= $client->getId() ?>"></td>
                            <td><?= $client->getId() ?></td>
                            <td><?= htmlspecialchars($client->getName()) ?></td>
                            <td><?= htmlspecialchars($client->getEmail()) ?></td>
                            <td><?= htmlspecialchars($client->getAddress()) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <button class="btn btn-primary text-white" id="btnNextStep">Siguiente</button>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center" id="paginationClients"></ul>
        </nav>
    </div>

    <!-- Paso 2: Selección de productos y servicios -->
    <div id="step2" style="display: none;">
        <h4>Seleccione Productos y Servicios</h4>

        <!-- Productos -->
        <div class="mb-4">
            <h5>Productos</h5>
            <div class="d-flex align-items-center gap-2 mb-2">
                <select id="productSelect" class="form-select flex-grow-1">
                    <option value="">Seleccione un producto</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= $product->getId() ?>" data-price="<?= $product->getPrice() ?>">
                            <?= htmlspecialchars($product->getName()) ?> - Q<?= number_format($product->getPrice(),2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" min="1" value="1" id="productQty" class="form-control" style="width: 80px;">
                <button class="btn btn-success text-white" id="btnAddProduct">Agregar</button>
            </div>
        </div>

        <!-- Servicios -->
        <div class="mb-4">
            <h5>Servicios</h5>
            <div class="d-flex align-items-center gap-2 mb-2">
                <select id="serviceSelect" class="form-select flex-grow-1">
                    <option value="">Seleccione un servicio</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= $service->getId() ?>" data-price="<?= $service->getPrice() ?>">
                            <?= htmlspecialchars($service->getName()) ?> - Q<?= number_format($service->getPrice(),2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" min="1" value="1" id="serviceQty" class="form-control" style="width: 80px;">
                <button class="btn btn-info text-white" id="btnAddService">Agregar</button>
            </div>
        </div>

        <!-- Tipo de entrega general -->
        <div class="mb-4">
            <h5>Tipo de Entrega</h5>
            <select id="deliveryType" class="form-select" style="width: 200px;">
                <option value="" disabled selected>Seleccione tipo de entrega</option>
                <option value="Local">Local</option>
                <option value="Domicilio">Domicilio</option>
            </select>
        </div>

        <!-- Detalle de Orden -->
        <h5>Detalle de Orden</h5>
        <table class="table table-bordered" id="orderItemsTable">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Nombre</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th colspan="2" id="orderTotal">Q0.00</th>
                </tr>
            </tfoot>
        </table>

        <div class="text-end mt-3">
            <button class="btn btn-primary text-white" id="btnCreateOrder">Generar Orden</button>
        </div>
    </div>
</div>

<script type="module">
import OrderManager from './js/modules/orders/OrderManager.js';

const clientId = <?= isset($_GET['client_id']) ? (int) $_GET['client_id'] : 'null' ?>;
const orderManager = new OrderManager(routesConfig.orders, {
    mode: 'create',
    clientId: clientId
});
</script>
