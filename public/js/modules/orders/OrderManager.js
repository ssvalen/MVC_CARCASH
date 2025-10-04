export default class OrderManager {
    constructor(config, options = {}) {
        this.config = config;
        this.mode = options.mode || 'create';
        this.selectedClientId = options.clientId || null;
        this.orderId = options.orderId || null;

        this.rowsPerPage = 5;
        this.currentPage = 1;
        this.clientsTable = $(this.config.tableId);
        this.pagination = $(this.config.paginationId);

        this.orderItems = [];
        this.deliveryType = null;

        this.initialize();
    }

    initialize() {
        if (this.mode === 'create') {
            this.allClientRows = this.clientsTable.find("tbody tr");
            this.filteredClientRows = this.allClientRows;

            this.setupClientSearch();
            this.updateClientPagination();
            this.setupCreateOrderEvents();
        } else if (this.mode === 'edit') {
            this.setupEditOrderEvents();
        }

        if (this.selectedClientId !== null) {
            this.showStep2IfClientSelected();
        }
    }

    // ------------------ Búsqueda de clientes ------------------
    setupClientSearch() {
        $("#clientSearch").on("input", (e) => {
            const term = $(e.currentTarget).val().toLowerCase();
            this.filteredClientRows = this.allClientRows.filter((i, row) => {
                return $(row).text().toLowerCase().includes(term);
            });
            this.currentPage = 1;
            this.updateClientPagination();
        });
    }

    // ------------------ Paginación ------------------
    updateClientPagination() {
        this.totalRows = this.filteredClientRows.length;
        this.totalPages = Math.max(Math.ceil(this.totalRows / this.rowsPerPage), 1);
        if (this.currentPage > this.totalPages) this.currentPage = this.totalPages;
        this.displayClientPage(this.currentPage);
        this.renderClientPagination();
    }

    displayClientPage(page) {
        const start = (page - 1) * this.rowsPerPage;
        const end = start + this.rowsPerPage;

        this.allClientRows.hide();
        this.filteredClientRows.slice(start, end).show();

        if (this.selectedClientId) {
            this.clientsTable
                .find(`input[name='selectedClient'][value='${this.selectedClientId}']`)
                .prop("checked", true);
        }
    }

    renderClientPagination() {
        let html = `<li class="page-item ${this.currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="${this.currentPage - 1}">&laquo;</a>
                    </li>`;

        for (let i = 1; i <= this.totalPages; i++) {
            html += `<li class="page-item ${i === this.currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                     </li>`;
        }

        html += `<li class="page-item ${this.currentPage === this.totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${this.currentPage + 1}">&raquo;</a>
                 </li>`;

        this.pagination.html(html);

        this.pagination.find(".page-link").off("click").on("click", (e) => {
            e.preventDefault();
            const selectedPage = parseInt($(e.currentTarget).data("page"));
            if (selectedPage >= 1 && selectedPage <= this.totalPages) {
                this.currentPage = selectedPage;
                this.displayClientPage(this.currentPage);
                this.renderClientPagination();
            }
        });
    }

    // ------------------ Eventos Crear Orden ------------------
    setupCreateOrderEvents() {
        $(document).on("change", "input[name='selectedClient']", (e) => {
            this.selectedClientId = $(e.currentTarget).val();
        });

        $("#btnNextStep").on("click", () => {
            if (!this.selectedClientId) {
                alert("Seleccione un cliente");
                return;
            }
            $("#step1").hide();
            $("#step2").show();
        });

        $(document).on("click", "#btnAddProduct", () => {
            const option = $("#productSelect option:selected");
            const id = option.val();
            const name = option.text();
            const price = parseFloat(option.data("price"));
            const qty = parseInt($("#productQty").val());
            if (!id || qty <= 0) {
                alert("Seleccione un producto y cantidad válida");
                return;
            }
            this.addItem({ id, name, price, qty, type: "product" });
            $("#productSelect").val("");
            $("#productQty").val(1);
        });

        $(document).on("click", "#btnAddService", () => {
            const option = $("#serviceSelect option:selected");
            const id = option.val();
            const name = option.text();
            const price = parseFloat(option.data("price"));
            const qty = parseInt($("#serviceQty").val());
            if (!id || qty <= 0) {
                alert("Seleccione un servicio y cantidad válida");
                return;
            }
            this.addItem({ id, name, price, qty, type: "service" });
            $("#serviceSelect").val("");
            $("#serviceQty").val(1);
        });

        $("#btnCreateOrder").on("click", () => {
            const deliveryType = $("#deliveryType").val();
            if (!deliveryType) {
                alert("Seleccione un tipo de entrega");
                return;
            }
            this.deliveryType = deliveryType;
            this.processOrder('create');
        });
    }

    // ------------------ Agregar y renderizar items ------------------
    addItem(item) {
        const existing = this.orderItems.find(i => i.id === item.id && i.type === item.type);
        if (existing) {
            existing.qty += item.qty;
        } else {
            this.orderItems.push(item);
        }
        this.renderOrderTable();
    }

    renderOrderTable() {
        const tbody = $("#orderItemsTable tbody");
        tbody.empty();
        this.orderItems.forEach((item, index) => {
            tbody.append(`
                <tr>
                    <td>${item.type === "product" ? "Producto" : "Servicio"}</td>
                    <td>${item.name}</td>
                    <td>Q${item.price.toFixed(2)}</td>
                    <td>${item.qty}</td>
                    <td>Q${(item.price * item.qty).toFixed(2)}</td>
                    <td>
                        <button class="btn btn-danger btn-sm removeItemBtn" data-index="${index}">X</button>
                    </td>
                </tr>
            `);
        });

        $(".removeItemBtn").off("click").on("click", (e) => {
            const index = $(e.currentTarget).data("index");
            this.orderItems.splice(index, 1);
            this.renderOrderTable();
        });

        // Actualizar total
        const total = this.orderItems.reduce((sum, item) => sum + item.price * item.qty, 0);
        $("#orderTotal").text(`Q${total.toFixed(2)}`);
    }

    // ------------------ Procesar orden ------------------
    processOrder(mode) {
        if (!this.selectedClientId) {
            alert("Seleccione un cliente");
            return;
        }

        if (this.orderItems.length === 0) {
            alert("Agregue al menos un producto o servicio");
            return;
        }

        if (!this.deliveryType) {
            alert("Seleccione un tipo de entrega");
            return;
        }

        const products = this.orderItems
            .filter(i => i.type === "product")
            .map(i => ({ product_id: i.id, quantity: i.qty, price: i.price }));

        const services = this.orderItems
            .filter(i => i.type === "service")
            .map(i => ({ service_id: i.id, quantity: i.qty, price: i.price }));

        const data = {
            client_id: this.selectedClientId,
            products,
            services,
            delivery_type: this.deliveryType
        };

        let url = "";
        if (mode === 'create') {
            data.date = new Date().toISOString().slice(0, 19).replace("T", " ");
            url = this.config.endpoints.create;
        } else {
            data.order_id = this.orderId;
            url = `${this.config.endpoints.update}/${this.orderId}`;
        }

        this.sendOrderRequest(url, data);
    }

    sendOrderRequest(url, data) {
        $.ajax({
            url,
            type: "POST",
            data,
            dataType: "json",
            success: (res) => {
                alert(res.message);
                if (res.success) window.location.href = this.config.endpoints.list;
            },
            error: () => {
                alert("Error al procesar la orden");
            }
        });
    }

    showStep2IfClientSelected() {
        if (this.selectedClientId) {
            $("#step1").hide();
            $("#step2").show();
        }
    }

    setupEditOrderEvents() {
        $("#btnUpdateOrder").on("click", () => {
            this.processOrder('edit');
        });
    }
}
