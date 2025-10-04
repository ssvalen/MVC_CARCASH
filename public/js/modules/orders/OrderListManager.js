export default class OrderListManager {
    constructor(config) {
        this.table = document.getElementById("ordersTable");
        this.pagination = document.getElementById("pagination");
        this.endpoints = config.endpoints;
        this.rowsPerPage = config.rowsPerPage || 5;
        this.currentPage = 1;

        this.init();
    }

    init() {
        this.rows = Array.from(this.table.tBodies[0].rows);
        this.filteredRows = [...this.rows];
        this.bindFilters();
        this.showPage(this.currentPage);
        this.bindActions();
    }

    bindFilters() {
        const clientInput = document.getElementById("filterClient");
        const dateInput = document.getElementById("filterDate");
        const deliverySelect = document.getElementById("filterDelivery");

        const applyFilters = () => {
            const clientTerm = clientInput.value.toLowerCase();
            const dateTerm = dateInput.value;
            const deliveryTerm = deliverySelect.value;

            this.filteredRows = this.rows.filter(row => {
                const client = row.cells[1].textContent.toLowerCase();
                const date = row.cells[4].textContent.trim();
                const delivery = row.cells[3].textContent.trim();

                const matchClient = client.includes(clientTerm);
                const matchDate = !dateTerm || date.startsWith(dateTerm);
                const matchDelivery = !deliveryTerm || delivery === deliveryTerm;

                return matchClient && matchDate && matchDelivery;
            });

            this.showPage(1);
        };

        clientInput.addEventListener("input", applyFilters);
        dateInput.addEventListener("change", applyFilters);
        deliverySelect.addEventListener("change", applyFilters);
    }

    showPage(page) {
        const pageCount = Math.max(Math.ceil(this.filteredRows.length / this.rowsPerPage), 1);

        // Validar que la página exista
        if (page > pageCount) page = pageCount;
        if (page < 1) page = 1;

        this.currentPage = page;

        // Ocultar todas
        this.rows.forEach(row => (row.style.display = "none"));

        const start = (page - 1) * this.rowsPerPage;
        const end = start + this.rowsPerPage;

        this.filteredRows.slice(start, end).forEach(row => row.style.display = "");
        this.renderPagination();
    }

    renderPagination() {
        this.pagination.innerHTML = "";
        const pageCount = Math.max(Math.ceil(this.filteredRows.length / this.rowsPerPage), 1);

        console.log("Filas filtradas:", this.filteredRows.length, " | PageCount:", pageCount);


        const prevLi = document.createElement("li");
        prevLi.classList.add("page-item");
        if (this.currentPage === 1) prevLi.classList.add("disabled");
        const prevA = document.createElement("a");
        prevA.classList.add("page-link");
        prevA.href = "#";
        prevA.textContent = "«";
        prevA.addEventListener("click", (e) => {
            e.preventDefault();
            if (this.currentPage > 1) this.showPage(this.currentPage - 1);
        });
        prevLi.appendChild(prevA);
        this.pagination.appendChild(prevLi);

        // Números de página
        for (let i = 1; i <= pageCount; i++) {
            const li = document.createElement("li");
            li.classList.add("page-item");
            if (i === this.currentPage) li.classList.add("active");

            const a = document.createElement("a");
            a.classList.add("page-link");
            a.href = "#";
            a.textContent = i;

            a.addEventListener("click", (e) => {
                e.preventDefault();
                this.showPage(i);
            });

            li.appendChild(a);
            this.pagination.appendChild(li);
        }

        // Botón "Siguiente"
        const nextLi = document.createElement("li");
        nextLi.classList.add("page-item");
        if (this.currentPage === pageCount) nextLi.classList.add("disabled");
        const nextA = document.createElement("a");
        nextA.classList.add("page-link");
        nextA.href = "#";
        nextA.textContent = "»";
        nextA.addEventListener("click", (e) => {
            e.preventDefault();
            if (this.currentPage < pageCount) this.showPage(this.currentPage + 1);
        });
        nextLi.appendChild(nextA);
        this.pagination.appendChild(nextLi);
    }

    bindActions() {
        this.table.addEventListener("click", (e) => {
            const btn = e.target.closest("button");
            if (!btn) return;

            const row = btn.closest("tr");
            if (!row) return;
            const id = row.dataset.id;

            if (btn.classList.contains("btnDelete")) {
                if (!confirm("¿Seguro de eliminar esta orden?")) return;

                fetch(`${this.endpoints.delete}/${id}`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ id })
                })
                .then(res => res.json())
                .then(resp => {
                    alert(resp.message);
                    if (resp.success) {
                        row.remove();
                        this.rows = Array.from(this.table.tBodies[0].rows);

                        // volver a aplicar filtros activos
                        const clientInput = document.getElementById("filterClient");
                        const event = new Event("input");
                        clientInput.dispatchEvent(event);
                    }
                })
                .catch(() => alert("Error al eliminar"));
            }

            if (btn.classList.contains("btnDetail")) {
                this.showOrderDetail(row);
            }
        });
    }

    showOrderDetail(row) {
        const items = JSON.parse(row.dataset.items || "[]");

        const productsBody = document.getElementById("productsTableBody");
        const servicesBody = document.getElementById("servicesTableBody");
        const productsTotalElem = document.getElementById("productsTotal");
        const servicesTotalElem = document.getElementById("servicesTotal");
        const orderTotalElem = document.getElementById("orderTotal");

        productsBody.innerHTML = "";
        servicesBody.innerHTML = "";

        let totalProducts = 0;
        let totalServices = 0;

        items.forEach(item => {
            const subtotal = item.price * item.quantity;
            const rowHTML = `<tr>
                <td>${item.description}</td>
                <td>${item.quantity}</td>
                <td>Q${item.price.toLocaleString('es-GT', {minimumFractionDigits:2})}</td>
                <td>Q${subtotal.toLocaleString('es-GT', {minimumFractionDigits:2})}</td>
            </tr>`;

            if (item.product_id) {
                productsBody.insertAdjacentHTML("beforeend", rowHTML);
                totalProducts += subtotal;
            } else if (item.service_id) {
                servicesBody.insertAdjacentHTML("beforeend", rowHTML);
                totalServices += subtotal;
            }
        });

        if (totalProducts === 0) productsBody.innerHTML = '<tr><td colspan="4" class="text-muted">No hay productos</td></tr>';
        if (totalServices === 0) servicesBody.innerHTML = '<tr><td colspan="4" class="text-muted">No hay servicios</td></tr>';

        productsTotalElem.textContent = `Q${totalProducts.toLocaleString('es-GT', {minimumFractionDigits:2})}`;
        servicesTotalElem.textContent = `Q${totalServices.toLocaleString('es-GT', {minimumFractionDigits:2})}`;
        orderTotalElem.textContent = `Q${(totalProducts + totalServices).toLocaleString('es-GT', {minimumFractionDigits:2})}`;

        new bootstrap.Modal(document.getElementById("detailModal")).show();
    }
}
