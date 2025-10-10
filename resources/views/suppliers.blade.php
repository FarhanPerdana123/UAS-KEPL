@extends('layouts.app')

@section('title', 'Suppliers Management')
@section('page-title', 'Suppliers Management')

@section('page-actions')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#supplierModal" onclick="openCreateModal()">
        <i class="fas fa-plus"></i> Add Supplier
    </button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Suppliers List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="suppliersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Product Available</th>
                                <th>Phone Number</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via Ajax -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Supplier Modal -->
<div class="modal fade" id="supplierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="supplierForm">
                <div class="modal-body">
                    <input type="hidden" id="supplierId" name="id">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="productAvailable" class="form-label">Product Available *</label>
                        <input type="text" class="form-control" id="productAvailable" name="productAvailable" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telephoneNumber" class="form-label">Telephone Number *</label>
                        <input type="text" class="form-control" id="telephoneNumber" name="telephoneNumber" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    loadSuppliers();
});

// Load suppliers data
function loadSuppliers() {
    $.get('/web/suppliers/data', function(response) {        
        let tbody = '';
        if (response.success && response.data.length > 0) {
            response.data.forEach(supplier => {
                tbody += `
                    <tr>
                        <td>${supplier.id}</td>
                        <td>${supplier.name}</td>
                        <td>${supplier.productAvailable}</td>
                        <td>${supplier.telephoneNumber}</td>
                        <td>${new Date(supplier.created_at).toLocaleDateString()}</td>
                        <td class="table-actions">
                            <button class="btn btn-sm btn-warning" onclick="editSupplier(${supplier.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteSupplier(${supplier.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = '<tr><td colspan="6" class="text-center">No suppliers found</td></tr>';
        }
        
        $('#suppliersTable tbody').html(tbody);
    }).fail(function(xhr) {
        showAlert('Error loading suppliers: ' + xhr.responseText, 'danger');
    });
}

// Open create modal
function openCreateModal() {
    $('#modalTitle').text('Add Supplier');
    $('#supplierForm')[0].reset();
    $('#supplierId').val('');
}

// Edit supplier
function editSupplier(id) {
    $.get(`/web/suppliers/${id}`, function(response) {
        if (response.success) {
            const supplier = response.data;
            $('#modalTitle').text('Edit Supplier');
            $('#supplierId').val(supplier.id);
            $('#name').val(supplier.name);
            $('#productAvailable').val(supplier.productAvailable);
            $('#telephoneNumber').val(supplier.telephoneNumber);
            $('#supplierModal').modal('show');
        }
    }).fail(function(xhr) {
        showAlert('Error loading supplier: ' + xhr.responseText, 'danger');
    });
}

// Delete supplier
function deleteSupplier(id) {
    if (confirm('Are you sure you want to delete this supplier?')) {
        $.ajax({
            url: `/web/suppliers/${id}`,
            method: 'DELETE',
            success: function(response) {
                showAlert(response.message, 'success');
                loadSuppliers();
            },
            error: function(xhr) {
                showAlert('Error deleting supplier: ' + xhr.responseText, 'danger');
            }
        });
    }
}

// Submit form
$('#supplierForm').submit(function(e) {
    e.preventDefault();
    
    const id = $('#supplierId').val();
    const url = id ? `/web/suppliers/${id}` : '/web/suppliers';
    const method = id ? 'PUT' : 'POST';
    
    const formData = {
        name: $('#name').val(),
        productAvailable: $('#productAvailable').val(),
        telephoneNumber: $('#telephoneNumber').val()
    };
    
    showLoading('#saveBtn');
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            hideLoading('#saveBtn');
            showAlert(response.message, 'success');
            $('#supplierModal').modal('hide');
            loadSuppliers();
        },
        error: function(xhr) {
            hideLoading('#saveBtn');
            const errors = xhr.responseJSON?.errors;
            if (errors) {
                let errorMessage = 'Validation errors:<br>';
                Object.keys(errors).forEach(key => {
                    errorMessage += `- ${errors[key].join('<br>')}<br>`;
                });
                showAlert(errorMessage, 'danger');
            } else {
                showAlert('Error saving supplier: ' + xhr.responseText, 'danger');
            }
        }
    });
});
</script>
@endsection