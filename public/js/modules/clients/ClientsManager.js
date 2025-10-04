export default class ClientsManager {
    constructor({ tableId, addBtnId, modalId, formId, paginationId, searchInputId, endpoints }) {
        this.table = document.querySelector(tableId);
        this.addBtn = document.querySelector(addBtnId);
        this.modal = $(modalId);
        this.form = $(formId);
        this.pagination = document.querySelector(paginationId);
        this.searchInput = document.querySelector(searchInputId);
        this.endpoints = endpoints;

        this.rowsPerPage = 5;
        this.currentPage = 1;

        this.init();
    }

    init() {
        this.setupAdd();
        this.setupEdit();
        this.setupDelete();
        this.setupFormSubmit();
        this.setupSearch();
        this.setupPagination();
    }

    setupAdd() {
        this.addBtn.addEventListener("click", () => {
            this.form[0].reset();
            $("#clientId").val("");
            this.modal.find(".modal-title").text("Agregar Cliente");
            this.modal.modal("show");
        });
    }

    setupEdit() {
        this.table.addEventListener("click", (e) => {
            if (!e.target.classList.contains("btnEdit")) return;
            const id = e.target.closest("tr").dataset.id;
            $.get(`${this.endpoints.get}/${id}`, (data) => {
                if (data) {
                    $("#clientId").val(data.id);
                    $("#name").val(data.name);
                    $("#email").val(data.email);
                    $("#address").val(data.address);

                    this.modal.find(".modal-title").text("Editar Cliente");
                    this.modal.modal("show");
                }
            }, "json");
        });
    }

    setupFormSubmit() {
        this.form.on("submit", (e) => {
            e.preventDefault();
            const id = $("#clientId").val();
            const url = id ? `${this.endpoints.update}/${id}` : this.endpoints.create;

            $.ajax({
                url,
                type: "POST",
                data: this.form.serialize(),
                dataType: "json",
                success: (response) => {
                    alert(response.message);
                    if (response.success) location.reload();
                },
                error: () => alert("Error al procesar la solicitud.")
            });
        });
    }

    setupDelete() {
        this.table.addEventListener("click", (e) => {
            if (!e.target.classList.contains("btnDelete")) return;
            if (!confirm("¿Seguro de eliminar este cliente?")) return;
            const id = e.target.closest("tr").dataset.id;

            $.post(`${this.endpoints.delete}/${id}`, (response) => {
                alert(response.message);
                if (response.success) location.reload();
            }, "json");
        });
    }

    setupSearch() {
        this.searchInput.addEventListener("input", () => {
            this.currentPage = 1; // reiniciar a la página 1
            this.setupPagination();
        });
    }

    setupPagination() {
        const allRows = Array.from(this.table.querySelectorAll("tbody tr"));

        const filterRows = () => {
            const searchTerm = this.searchInput.value.toLowerCase();
            return allRows.filter(row => {
                const nameCell = row.querySelector("td:nth-child(2)").textContent.toLowerCase();
                const match = nameCell.includes(searchTerm);
                row.style.display = match ? "" : "none";
                return match;
            });
        };

        const render = () => {
            const filteredRows = filterRows();
            const pageCount = Math.max(Math.ceil(filteredRows.length / this.rowsPerPage), 1);

            const start = (this.currentPage - 1) * this.rowsPerPage;
            const end = start + this.rowsPerPage;

            filteredRows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? "" : "none";
            });

            // renderizar paginación
            let paginationHTML = `
                <li class="page-item ${this.currentPage === 1 ? "disabled" : ""}">
                    <a class="page-link" href="#" data-page="${this.currentPage - 1}" aria-label="Anterior">
                        <span aria-hidden="true">&laquo</span>
                    </a>
                </li>`;

            for (let i = 1; i <= pageCount; i++) {
                paginationHTML += `
                    <li class="page-item ${i === this.currentPage ? "active" : ""}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
            }

            paginationHTML += `
                <li class="page-item ${this.currentPage === pageCount ? "disabled" : ""}">
                    <a class="page-link" href="#" data-page="${this.currentPage + 1}" aria-label="Siguiente">
                        <span aria-hidden="true">&raquo</span>
                    </a>
                </li>`;

            this.pagination.innerHTML = paginationHTML;
        };

        render();

        this.pagination.addEventListener("click", (e) => {
            if (!e.target.classList.contains("page-link")) return;
            e.preventDefault();
            const page = parseInt(e.target.dataset.page);
            const filteredRows = filterRows();
            const pageCount = Math.max(Math.ceil(filteredRows.length / this.rowsPerPage), 1);

            if (page > 0 && page <= pageCount) {
                this.currentPage = page;
                render();
            }
        });
    }
}
