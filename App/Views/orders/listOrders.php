<div class="container mt-5">
    <h1 class="text-center mb-4">Gestión de Órdenes</h1>

    <div class="mb-3 text-end">
        <a href="?route=orders/create" class="btn btn-success" id="btnAddOrder">Agregar Orden</a>
    </div>

    <!-- Filtros -->
    <div class="mb-3 d-flex gap-2">
        <input type="text" id="filterClient" class="form-control" placeholder="Filtrar por cliente">
        <input type="date" id="filterDate" class="form-control">
        <select id="filterDelivery" class="form-select">
            <option value="">Todos los tipos de entrega</option>
            <option value="Local">Local</option>
            <option value="Domicilio">Domicilio</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center" id="ordersTable">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Correo</th>
                    <th>Tipo entrega</th>
                    <th>Fecha</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order):
                        $client = $clientsById[$order->getClientId()] ?? null;
                        $itemsArray = array_map(fn($i) => $i->toArray(), $order->getItems());
                        $orderTotal = array_sum(array_map(fn($i) => $i->getQuantity() * $i->getPrice(), $order->getItems()));
                    ?>
                        <tr 
                            data-id="<?= $order->getId() ?>" 
                            data-client="<?= $order->getClientId() ?>" 
                            data-items='<?= json_encode($itemsArray) ?>'>
                            <td><?= $order->getId() ?></td>
                            <td><?= $client ? htmlspecialchars($client->getName()) : 'N/A' ?></td>
                            <td><?= $client ? htmlspecialchars($client->getEmail()) : 'N/A' ?></td>
                            <td><?= $order->getDeliveryType() ?></td>
                            <td><?= $order->getDate() ?></td>
                            <td><?= count($order->getItems()) ?></td>
                            <td>Q<?= number_format($orderTotal, 2, '.', ',') ?></td>
                            <td>
                                <button class="btn btn-info btn-sm btnDetail">Detalle</button>
                                <button class="btn btn-danger btn-sm btnDelete">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-muted">No hay órdenes disponibles</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center" id="pagination"></ul>
    </nav>
</div>

<!-- Modal Detalle -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de la Orden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold">Productos</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Descripción</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Productos:</th>
                                <th id="productsTotal">Q0.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <h6 class="fw-bold">Servicios</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Descripción</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="servicesTableBody"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Servicios:</th>
                                <th id="servicesTotal">Q0.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-end fw-bold fs-5">
                    Total Orden: <span id="orderTotal">Q0.00</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module">
     import OrderListManager from './js/modules/orders/OrderListManager.js';
     document.addEventListener("DOMContentLoaded", () => {
         new OrderListManager(routesConfig.orders);
     });
</script>
