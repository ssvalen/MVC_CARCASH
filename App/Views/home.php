<div class="container-fluid p-4">

    <h1 class="mb-4 text-center">Dashboard</h1>

    <!-- Estadísticas rápidas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">Clientes</h5>
                    <p class="card-text fs-2" id="totalClients">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">Productos</h5>
                    <p class="card-text fs-2" id="totalProducts">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5 class="card-title">Servicios</h5>
                    <p class="card-text fs-2" id="totalServices">0</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5 class="card-title">Órdenes</h5>
                    <p class="card-text fs-2" id="totalOrders">0</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tablas de detalle -->
    <div class="accordion" id="dashboardAccordion">

        <!-- Clientes -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingClients">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseClients">
                    Clientes
                </button>
            </h2>
            <div id="collapseClients" class="accordion-collapse collapse show" data-bs-parent="#dashboardAccordion">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="clientsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Dirección</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingProducts">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProducts">
                    Productos
                </button>
            </h2>
            <div id="collapseProducts" class="accordion-collapse collapse" data-bs-parent="#dashboardAccordion">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="productsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicios -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingServices">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServices">
                    Servicios
                </button>
            </h2>
            <div id="collapseServices" class="accordion-collapse collapse" data-bs-parent="#dashboardAccordion">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="servicesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Precio</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Órdenes -->
        <div class="accordion-item mb-3">
            <h2 class="accordion-header" id="headingOrders">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrders">
                    Órdenes
                </button>
            </h2>
            <div id="collapseOrders" class="accordion-collapse collapse" data-bs-parent="#dashboardAccordion">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center" id="ordersTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Tipo entrega</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script type="module">
async function loadDashboard() {
    try {
        const res = await fetch('index.php?route=dashboard/getData');
        const data = await res.json();

        // Actualizar estadísticas
        document.getElementById('totalClients').textContent = data.clients.length;
        document.getElementById('totalProducts').textContent = data.products.length;
        document.getElementById('totalServices').textContent = data.services.length;
        document.getElementById('totalOrders').textContent = data.orders.length;

        // Renderizar clientes
        const clientsBody = document.querySelector('#clientsTable tbody');
        clientsBody.innerHTML = '';
        data.clients.forEach(c => {
            clientsBody.innerHTML += `
                <tr>
                    <td>${c.id}</td>
                    <td>${c.name}</td>
                    <td>${c.email}</td>
                    <td>${c.address}</td>
                </tr>`;
        });

        // Renderizar productos
        const productsBody = document.querySelector('#productsTable tbody');
        productsBody.innerHTML = '';
        data.products.forEach(p => {
            productsBody.innerHTML += `
                <tr>
                    <td>${p.id}</td>
                    <td>${p.name}</td>
                    <td>${p.description}</td>
                    <td>Q${parseFloat(p.price).toFixed(2)}</td>
                </tr>`;
        });

        // Renderizar servicios
        const servicesBody = document.querySelector('#servicesTable tbody');
        servicesBody.innerHTML = '';
        data.services.forEach(s => {
            servicesBody.innerHTML += `
                <tr>
                    <td>${s.id}</td>
                    <td>${s.name}</td>
                    <td>${s.description}</td>
                    <td>Q${parseFloat(s.price).toFixed(2)}</td>
                </tr>`;
        });

        // Renderizar órdenes
        const ordersBody = document.querySelector('#ordersTable tbody');
        ordersBody.innerHTML = '';
        data.orders.forEach(o => {
            ordersBody.innerHTML += `
                <tr>
                    <td>${o.id}</td>
                    <td>${o.client_name}</td>
                    <td>${o.date}</td>
                    <td>${o.delivery_type}</td>
                    <td>${o.total_items}</td>
                    <td>Q${parseFloat(o.total_amount).toFixed(2)}</td>
                </tr>`;
        });

    } catch (err) {
        console.error('Error cargando dashboard:', err);
    }
}

document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
