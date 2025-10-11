@extends('layouts.app')

@section('title', 'Transactions Management')
@section('page-title', 'Transactions Management')

@section('page-actions')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionModal" onclick="openCreateModal()">
        <i class="fas fa-plus"></i> Add Transaction
    </button>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Transactions List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="transactionsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Transaction Date</th>
                                <th>Price</th>
                                <th>Amount</th>
                                <th>Sold</th>
                                <th>Remaining</th>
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

<!-- Transaction Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transactionForm">
                <div class="modal-body">
                    <input type="hidden" id="transactionId" name="id">
                    
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product *</label>
                        <select class="form-control" id="product_id" name="product_id" required>
                            <option value="">Select Product...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transactionDate" class="form-label">Transaction Date *</label>
                        <input type="date" class="form-control" id="transactionDate" name="transactionDate" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" class="form-control" id="price" name="price" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="sold" class="form-label">Sold</label>
                        <input type="number" class="form-control" id="sold" name="sold" min="0">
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
    loadTransactions();
    loadProducts();
});

// Load transactions data
function loadTransactions() {
    $.get('/web/transactions/data', function(response) {        
        let tbody = '';
        if (response.success && response.data.length > 0) {
            response.data.forEach(transaction => {
                const remaining = (transaction.amount || 0) - (transaction.sold || 0);
                tbody += `
                    <tr>
                        <td>${transaction.id}</td>
                        <td>${transaction.product ? transaction.product.name : 'No Product'}</td>
                        <td>${new Date(transaction.transactionDate).toLocaleDateString()}</td>
                        <td>${transaction.price ? 'Rp ' + parseInt(transaction.price).toLocaleString() : '-'}</td>
                        <td>${transaction.amount || 0}</td>
                        <td>${transaction.sold || 0}</td>
                        <td>${remaining}</td>
                        <td>${new Date(transaction.created_at).toLocaleDateString()}</td>
                        <td class="table-actions">
                            <button class="btn btn-sm btn-warning" onclick="editTransaction(${transaction.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteTransaction(${transaction.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = '<tr><td colspan="9" class="text-center">No transactions found</td></tr>';
        }
        
        $('#transactionsTable tbody').html(tbody);
    }).fail(function(xhr) {
        showAlert('Error loading transactions: ' + xhr.responseText, 'danger');
    });
}

// Load products for dropdown
function loadProducts() {
    $.get('/web/products/data', function(response) {
        if (response.success) {
            let options = '<option value="">Select Product...</option>';
            response.data.forEach(product => {
                options += `<option value="${product.id}">${product.name}</option>`;
            });
            $('#product_id').html(options);
        }
    });
}

// Open create modal
function openCreateModal() {
    $('#modalTitle').text('Add Transaction');
    $('#transactionForm')[0].reset();
    $('#transactionId').val('');
    $('#transactionDate').val(new Date().toISOString().split('T')[0]); // Set today's date
}

// Edit transaction
function editTransaction(id) {
    $.get(`/web/transactions/${id}`, function(response) {
        if (response.success) {
            const transaction = response.data;
            $('#modalTitle').text('Edit Transaction');
            $('#transactionId').val(transaction.id);
            $('#product_id').val(transaction.product_id);
            $('#transactionDate').val(transaction.transactionDate);
            $('#price').val(transaction.price || '');
            $('#amount').val(transaction.amount || '');
            $('#sold').val(transaction.sold || '');
            $('#transactionModal').modal('show');
        }
    }).fail(function(xhr) {
        showAlert('Error loading transaction: ' + xhr.responseText, 'danger');
    });
}

// Delete transaction
function deleteTransaction(id) {
    if (confirm('Are you sure you want to delete this transaction?')) {
        $.ajax({
            url: `/web/transactions/${id}`,
            method: 'DELETE',
            success: function(response) {
                showAlert(response.message, 'success');
                loadTransactions();
            },
            error: function(xhr) {
                showAlert('Error deleting transaction: ' + xhr.responseText, 'danger');
            }
        });
    }
}

// Submit form
$('#transactionForm').submit(function(e) {
    e.preventDefault();
    
    const id = $('#transactionId').val();
    const url = id ? `/web/transactions/${id}` : '/web/transactions';
    const method = id ? 'PUT' : 'POST';
    
    const formData = {
        product_id: $('#product_id').val(),
        transactionDate: $('#transactionDate').val(),
        price: $('#price').val() || null,
        amount: $('#amount').val() || null,
        sold: $('#sold').val() || null
    };
    
    showLoading('#saveBtn');
    
    $.ajax({
        url: url,
        method: method,
        data: formData,
        success: function(response) {
            hideLoading('#saveBtn');
            showAlert(response.message, 'success');
            $('#transactionModal').modal('hide');
            loadTransactions();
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
                showAlert('Error saving transaction: ' + xhr.responseText, 'danger');
            }
        }
    });
});
</script>
@endsection