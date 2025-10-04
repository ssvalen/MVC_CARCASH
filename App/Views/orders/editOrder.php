<div class="container mt-5">
    <h1 class="text-center mb-4">Editar Orden</h1>

    <?php if (!$order): ?>
        <div class="alert alert-danger">Orden no encontrada</div>
    <?php else: ?>
        <div id="step1">
            <h4>Cliente</h4>
            <?php if ($client): ?>
                <div class="card p-3 mb-3">
                    <p><strong>ID:</strong> <?= $client->getId() ?></p>
                    <p><strong>Nombre:</strong> <?= htmlspecialchars($client->getName()) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($client->getEmail()) ?></p>
                    <p><strong>Dirección:</strong> <?= htmlspecialchars($client->getAddress()) ?></p>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">Cliente no encontrado</div>
            <?php endif; ?>

        </div>

        <!-- Paso 2: Productos y Servicios -->
        <div id="step2">
            <h4>Productos y Servicios</h4>

            <h5>Productos</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product):
                        $existingQty = 0;
                        foreach ($order->getItems() as $item) {
                            if ($item->getType() === 'product' && $item->getRelatedId() === $product->getId()) {
                                $existingQty = $item->getQuantity();
                                break;
                            }
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($product->getName()) ?></td>
                            <td>Q<?= number_format($product->getPrice(), 2) ?></td>
                            <td>
                                <input type="number" min="0" value="<?= $existingQty ?>"
                                    class="form-control productQty"
                                    data-id="<?= $product->getId() ?>"
                                    data-price="<?= $product->getPrice() ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h5>Servicios</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service):
                        $existingQty = 0;
                        foreach ($order->getItems() as $item) {
                            if ($item->getType() === 'service' && $item->getRelatedId() === $service->getId()) {
                                $existingQty = $item->getQuantity();
                                break;
                            }
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($service->getName()) ?></td>
                            <td>Q<?= number_format($service->getPrice(), 2) ?></td>
                            <td>
                                <input type="number" min="0" value="<?= $existingQty ?>"
                                    class="form-control serviceQty"
                                    data-id="<?= $service->getId() ?>"
                                    data-price="<?= $service->getPrice() ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button class="btn btn-success" id="btnUpdateOrder">Actualizar Orden</button>
        </div>

        <script type="module">
            import OrderManager from './js/modules/orders/OrderManager.js ';


            const orderManagerEdit = new OrderManager(routesConfig.orders, {
                mode: 'edit', 
                orderId: <?= $order->getId() ?>,
                clientId: <?= $order->getClientId() ?> 
            })

        </script>



    <?php endif; ?>
</div>