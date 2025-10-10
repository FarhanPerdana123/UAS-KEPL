@extends('layouts.app')

@section('title', 'Products Management')
@section('page-title', 'Products Management')

@section('page-actions')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="openCreateModal()">
        <i class="fas fa-plus"></i> Add Product
    </button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Products List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="productsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Buy Price</th>
                                <th>Sell Price</th>
                                <th>Stock</th>
                                <th>Supplier</th>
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

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="productForm">
                <div class="modal-body">
                    <input type="hidden" id="productId" name="id">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="buyprice" class="form-label">Buy Price *</label>
                        <input type="number" class="form-control" id="buyprice" name="buyprice" required min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sellprice" class="form-label">Sell Price *</label>
                        <input type="number" class="form-control" id="sellprice" name="sellprice" required min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock *</label>
                        <input type="number" class="form-control" id="stock" name="stock" required min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="supplier_id" class="form-label">Supplier *</label>
                        <select class="form-control" id="supplier_id" name="supplier_id" required>
                            <option value="">Select Supplier...</option>
                        </select>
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
    loadProducts();
    loadSuppliers();
});

// Load products data
function loadProducts() {
    $.get('/web/products/data', function(response) {
        let tbody = '';
        if (response.success && response.data.length > 0) {
            response.data.forEach(product => {
                tbody += `
                    <tr>
                        <td>${product.id}</td>
                        <td>${product.name}</td>
                        <td>Rp ${parseInt(product.buyprice).toLocaleString()}</td>
                        <td>Rp ${parseInt(product.sellprice).toLocaleString()}</td>
                        <td>${product.stock}</td>
                        <td>${product.supplier ? product.supplier.name : 'No Supplier'}</td>
                        <td>${new Date(product.created_at).toLocaleDateString()}</td>
                        <td class="table-actions">
                            <button class="btn btn-sm btn-warning" onclick="editProduct(${product.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = '<tr><td colspan="8" class="text-center">No products found</td></tr>';
        }
        
        $('#productsTable tbody').html(tbody);
    }).fail(function(xhr) {
        showAlert('Error loading products: ' + xhr.responseText, 'danger');
    });
}

// Load suppliers for dropdown
function loadSuppliers() {
    $.get('/web/suppliers/data', function(response) {
        if (response.success) {
            let options = '<option value="">Select Supplier...</option>';
            response.data.forEach(supplier => {
                options += `<option value="${supplier.id}">${supplier.name}</option>`;
            });
            $('#supplier_id').html(options);
        }
    });
}

// Open create modal
function openCreateModal() {
    $('#modalTitle').text('Add Product');
    $('#productForm')[0].reset();
    $('#productId').val('');
}

// Edit product
function editProduct(id) {
    $.get(`/web/products/${id}`, function(response) {
        if (response.success) {
            const product = response.data;
            $('#modalTitle').text('Edit Product');
            $('#productId').val(product.id);
            $('#name').val(product.name);
            $('#buyprice').val(product.buyprice);
            $('#sellprice').val(product.sellprice);
            $('#stock').val(product.stock);
            $('#supplier_id').val(product.supplier_id);
            $('#productModal').modal('show');
        }
    }).fail(function(xhr) {
        showAlert('Error loading product: ' + xhr.responseText, 'danger');
    });
}

// Delete product
function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        $.ajax({
            url: `/web/products/${id}`,
            method: 'DELETE',
            success: function(response) {
                showAlert(response.message, 'success');
                loadProducts();
            },
            error: function(xhr) {
                showAlert('Error deleting product: ' + xhr.responseText, 'danger');
            }
        });
    }
}

// Submit form
$('#productForm').submit(function(e) {
    e.preventDefault();
    
    const id = $('#productId').val();
    const url = id ? `/web/products/${id}` : '/web/products';
    const method = id ? 'PUT' : 'POST';
    
    const formData = {
        name: $('#name').val(),
        buyprice: $('#buyprice').val(),
        sellprice: $('#sellprice').val(),
        stock: $('#stock').val(),
        supplier_id: $('#supplier_id').val()
    };
    
    showLoading('#saveBtn');
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            hideLoading('#saveBtn');
            showAlert(response.message, 'success');
            $('#productModal').modal('hide');
            loadProducts();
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
                showAlert('Error saving product: ' + xhr.responseText, 'danger');
            }
        }
    });
});
</script>
@endsection