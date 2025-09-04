@extends('layouts.app')

@section('content')
<div class="pos-container">
    <!-- Header -->
    <div class="pos-header">
        <div class="header-content">
            <h1 class="pos-title">
                <i class="fas fa-cash-register"></i>
                Transaksi Baru
            </h1>
            <div class="header-actions">
                <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <form action="{{ route('transactions.store') }}" method="POST" class="pos-form">
        @csrf
        <div class="pos-content">
            <!-- Left Panel - Customer & Payment -->
            <div class="pos-sidebar">
                <!-- Customer Selection -->
                <div class="pos-card customer-card">
                    <div class="card-header">
                        <h3><i class="fas fa-user"></i> Pelanggan</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <select name="id_pelanggan" class="form-select" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id_pelanggan }}">{{ $c->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="pos-card payment-card">
                    <div class="card-header">
                        <h3><i class="fas fa-credit-card"></i> Pembayaran</h3>
                    </div>
                    <div class="card-body">
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="status_pembayaran" value="Lunas" checked>
                                <div class="payment-btn lunas">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Lunas</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="status_pembayaran" value="Belum Lunas">
                                <div class="payment-btn pending">
                                    <i class="fas fa-clock"></i>
                                    <span>Belum Lunas</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Total Summary -->
                <div class="pos-card total-card">
                    <div class="card-header">
                        <h3><i class="fas fa-calculator"></i> Total</h3>
                    </div>
                    <div class="card-body">
                        <div class="total-display">
                            <div class="total-amount" id="total-amount">Rp 0</div>
                            <div class="total-items" id="total-items">0 items</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Products -->
            <div class="pos-main">
                <div class="pos-card products-card">
                    <div class="card-header">
                        <h3><i class="fas fa-shopping-cart"></i> Produk</h3>
                        <button type="button" class="btn btn-primary btn-add-product" onclick="tambahProduk()">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="produk-container" class="products-container">
                            <div class="product-item">
                                <div class="product-row">
                                    <div class="product-select">
                                        <label>Produk</label>
                                        <select name="id_produk[]" class="form-select product-dropdown" onchange="updateTotal()">
                                            <option value="">Pilih Produk</option>
                                            @foreach($products as $p)
                                                <option value="{{ $p->id_produk }}" data-price="{{ $p->harga }}">
                                                    {{ $p->nama }} - Rp{{ number_format($p->harga,0,',','.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="product-quantity">
                                        <label>Jumlah</label>
                                        <div class="quantity-controls">
                                            <button type="button" class="qty-btn minus" onclick="changeQuantity(this, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" name="jumlah[]" class="form-control quantity-input" value="1" min="1" onchange="updateTotal()">
                                            <button type="button" class="qty-btn plus" onclick="changeQuantity(this, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="product-subtotal">
                                        <label>Subtotal</label>
                                        <div class="subtotal-amount">Rp 0</div>
                                    </div>
                                    <div class="product-actions">
                                        <button type="button" class="btn btn-danger btn-remove" onclick="hapusProduk(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="pos-footer">
            <div class="footer-actions">
                <a href="{{ url()->previous() }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success btn-lg btn-save">
                    <i class="fas fa-save"></i> Simpan Transaksi
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Modern POS Styling */
.pos-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
}

.pos-header {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pos-title {
    font-size: 28px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.pos-title i {
    color: #3498db;
    margin-right: 10px;
}

.pos-content {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 20px;
}

.pos-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(45deg, #3498db, #2980b9);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 500;
}

.card-header i {
    margin-right: 8px;
}

.card-body {
    padding: 20px;
}

/* Customer Card */
.customer-card .form-select {
    border: 2px solid #e0e6ed;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 16px;
    transition: all 0.3s ease;
}

.customer-card .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

/* Payment Options */
.payment-options {
    display: flex;
    gap: 10px;
}

.payment-option {
    flex: 1;
    cursor: pointer;
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-btn {
    padding: 15px;
    border-radius: 10px;
    text-align: center;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    font-weight: 500;
}

.payment-btn.lunas {
    background: #d5f4e6;
    color: #27ae60;
}

.payment-btn.pending {
    background: #fff3cd;
    color: #f39c12;
}

.payment-option input:checked + .payment-btn {
    border-color: currentColor;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Total Display */
.total-display {
    text-align: center;
}

.total-amount {
    font-size: 32px;
    font-weight: 700;
    color: #27ae60;
    margin-bottom: 5px;
}

.total-items {
    color: #7f8c8d;
    font-size: 14px;
}

/* Products */
.products-card .card-header {
    background: linear-gradient(45deg, #e67e22, #d35400);
}

.btn-add-product {
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    color: white;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 14px;
}

.btn-add-product:hover {
    background: rgba(255,255,255,0.3);
    border-color: rgba(255,255,255,0.5);
}

.product-item {
    border: 2px solid #ecf0f1;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.product-item:hover {
    border-color: #3498db;
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.1);
}

.product-row {
    display: grid;
    grid-template-columns: 1fr 150px 120px 50px;
    gap: 15px;
    align-items: end;
}

.form-group label,
.product-select label,
.product-quantity label,
.product-subtotal label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #2c3e50;
    font-size: 14px;
}

.form-select,
.form-control {
    border: 2px solid #e0e6ed;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-select:focus,
.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    outline: none;
}

.quantity-controls {
    display: flex;
    align-items: center;
    border: 2px solid #e0e6ed;
    border-radius: 8px;
    overflow: hidden;
}

.qty-btn {
    background: #f8f9fa;
    border: none;
    padding: 10px 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #6c757d;
}

.qty-btn:hover {
    background: #e9ecef;
    color: #3498db;
}

.quantity-input {
    border: none;
    text-align: center;
    width: 60px;
    padding: 10px 5px;
    font-weight: 500;
}

.subtotal-amount {
    font-size: 16px;
    font-weight: 600;
    color: #27ae60;
    text-align: right;
    padding: 10px 0;
}

.btn-remove {
    border-radius: 8px;
    padding: 10px;
    margin-top: 25px;
}

/* Footer */
.pos-footer {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.footer-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-lg {
    padding: 12px 30px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 10px;
    border: none;
    transition: all 0.3s ease;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-success {
    background: linear-gradient(45deg, #27ae60, #2ecc71);
    color: white;
}

.btn-save {
    min-width: 200px;
}

.btn-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .pos-content {
        grid-template-columns: 1fr;
    }
    
    .product-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .footer-actions {
        flex-direction: column;
        gap: 10px;
    }
    
    .footer-actions .btn-lg {
        width: 100%;
    }
}

/* Animation */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-item {
    animation: slideIn 0.3s ease;
}
</style>

<script>
let productCounter = 0;

function tambahProduk() {
    let container = document.getElementById('produk-container');
    let item = document.querySelector('.product-item').cloneNode(true);
    
    // Reset values
    item.querySelector('select').value = '';
    item.querySelector('input[type="number"]').value = '1';
    item.querySelector('.subtotal-amount').textContent = 'Rp 0';
    
    container.appendChild(item);
    updateTotal();
}

function hapusProduk(btn) {
    let container = document.getElementById('produk-container');
    if (container.children.length > 1) {
        btn.closest('.product-item').remove();
        updateTotal();
    }
}

function changeQuantity(btn, change) {
    let input = btn.parentNode.querySelector('.quantity-input');
    let newValue = parseInt(input.value) + change;
    if (newValue >= 1) {
        input.value = newValue;
        updateSubtotal(input.closest('.product-item'));
        updateTotal();
    }
}

function updateSubtotal(productItem) {
    let select = productItem.querySelector('.product-dropdown');
    let quantityInput = productItem.querySelector('.quantity-input');
    let subtotalDiv = productItem.querySelector('.subtotal-amount');
    
    let selectedOption = select.options[select.selectedIndex];
    let price = selectedOption.dataset.price || 0;
    let quantity = parseInt(quantityInput.value) || 0;
    let subtotal = price * quantity;
    
    subtotalDiv.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
}

function updateTotal() {
    let total = 0;
    let totalItems = 0;
    
    document.querySelectorAll('.product-item').forEach(item => {
        let select = item.querySelector('.product-dropdown');
        let quantityInput = item.querySelector('.quantity-input');
        
        if (select.value) {
            let selectedOption = select.options[select.selectedIndex];
            let price = parseInt(selectedOption.dataset.price) || 0;
            let quantity = parseInt(quantityInput.value) || 0;
            
            total += price * quantity;
            totalItems += quantity;
            
            updateSubtotal(item);
        }
    });
    
    document.getElementById('total-amount').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    document.getElementById('total-items').textContent = totalItems + ' items';
}

function resetForm() {
    if (confirm('Apakah Anda yakin ingin mereset form?')) {
        document.querySelector('.pos-form').reset();
        
        // Keep only one product item
        let container = document.getElementById('produk-container');
        while (container.children.length > 1) {
            container.removeChild(container.lastChild);
        }
        
        updateTotal();
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to existing dropdowns
    document.querySelectorAll('.product-dropdown').forEach(select => {
        select.addEventListener('change', updateTotal);
    });
    
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', updateTotal);
    });
});
</script>
@endsection