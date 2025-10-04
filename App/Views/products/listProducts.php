<!-- Botón para abrir el modal de agregar producto -->
<div class="text-end mb-3">
    <button class="btn btn-success" onclick="openProductModal()">Agregar Producto</button>
</div>

<!-- Modal único para agregar/editar producto -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="productForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Agregar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="productId">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="name" id="productName" required>
                    </div>
                    <div class="mb-3">
                        <label for="productDescription" class="form-label">Descripción</label>
                        <textarea class="form-control" name="description" id="productDescription" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="productPrice" class="form-label">Precio</label>
                        <input type="number" class="form-control" name="price" id="productPrice" step="0.01" required>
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

<!-- Lista de productos -->
<div class="row">
    <?php if (!empty($data['products'])): ?>
        <?php foreach ($data['products'] as $producto): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary"><?= htmlspecialchars($producto->getName()) ?></h5>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars($producto->getDescription()) ?></p>
                        <p class="fw-bold text-success">Q <?= number_format($producto->getPrice(), 2) ?></p>
                        <div class="mt-auto d-flex justify-content-between">
                            <button class="btn btn-warning btn-sm" onclick="openProductModal(<?= $producto->getId() ?>)">Editar</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $producto->getId() ?>)">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center text-muted">No hay productos disponibles.</p>
    <?php endif; ?>
</div>


<script type="module">
import ProductManager from './js/modules/products/ProductManager.js';

document.addEventListener('DOMContentLoaded', () => {
    const productManager = new ProductManager(routesConfig.products);
    window.openProductModal = id => productManager.openModal(id);
    window.deleteProduct = id => productManager.deleteProduct(id);
});
</script>