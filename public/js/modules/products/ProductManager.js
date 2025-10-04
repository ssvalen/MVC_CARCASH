export default class ProductManager {
    constructor(config) {
        this.config = config;

        // DOM
        this.modal = $(config.modalSelector);
        this.form = $(config.formSelector);
        this.addBtn = config.addBtnSelector ? $(config.addBtnSelector) : null;

        // Campos
        this.fields = config.fields;

        // Endpoints
        this.endpoints = config.endpoints;

        if (!this.modal.length || !this.form.length) return;

        this.bootstrapModal = new bootstrap.Modal(this.modal[0]);
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        this.form.on('submit', e => this.handleFormSubmit(e));
        if (this.addBtn) this.addBtn.on('click', () => this.openAddModal());
    }

    openModal(id = null) {
        if (id) this.openEditModal(id);
        else this.openAddModal();
    }

    openAddModal() {
        this.resetForm();
        this.bootstrapModal.show();
    }

    openEditModal(id) {
        $.getJSON(`${this.endpoints.get}/${id}`)
            .done(data => {
                if (!data) return this.showAlert('Producto no encontrado', false);
                this.populateForm(data);
                this.bootstrapModal.show();
            })
            .fail(() => this.showAlert('Error al cargar el producto', false));
    }

    populateForm(data) {
        this.form.find(this.fields.modalTitle).text('Editar Producto');
        this.form.find(this.fields.id).val(data.id);
        this.form.find(this.fields.name).val(data.name);
        this.form.find(this.fields.description).val(data.description);
        this.form.find(this.fields.price).val(data.price);
    }

    resetForm() {
        this.form.find(this.fields.modalTitle).text('Agregar Producto');
        this.form[0].reset();
        this.form.find(this.fields.id).val('');
    }

    handleFormSubmit(event) {
        event.preventDefault();
        const id = this.form.find(this.fields.id).val();
        const url = id ? `${this.endpoints.update}/${id}` : this.endpoints.create;

        const formData = new FormData(this.form[0]);

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        })
        .done(resp => {
            this.bootstrapModal.hide();
            this.showAlert(resp.message, resp.success);
        })
        .fail(() => this.showAlert('Error al procesar la solicitud', false));
    }

    deleteProduct(id) {
        if (!confirm('¿Seguro que deseas eliminar este producto?')) return;

        $.post(`${this.endpoints.delete}/${id}`, {}, resp => {
            this.showAlert(resp.message, resp.success);
        }, 'json')
        .fail(() => this.showAlert('Error al eliminar el producto', false));
    }

    showAlert(message, reload = false) {
        alert(message);
        if (reload) location.reload();
    }
}
