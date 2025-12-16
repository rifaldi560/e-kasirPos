@extends('layouts.app')

@section('content')
{{-- <div class="text-start mb-3">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div> --}}
<h1>Coffe Shop 21 </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Pencarian Produk</h5>
                </div>
                <div class="card-body">
                    <input type="text" id="product-search" class="form-control" placeholder="Cari produk...">
                    <div id="search-results" class="mt-3">
                        <div id="all-products" class="row">
                            <!-- Products will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Keranjang</h5>
                </div>
                <div class="card-body">
                    <div id="cart-items"></div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <span id="total-amount">Rp 0</span>
                    </div>
                    <form id="checkout-form" method="POST" action="{{ route('cashier.checkout') }}">
                        @csrf
                        <input type="hidden" name="cart" id="cart-data">
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran</label>
                            <select class="form-control" id="payment_method" name="payment_method" onchange="togglePaidAmount()">
                                <option value="cash">Tunai</option>
                            </select>
                        </div>
                        <div class="mb-3" id="paid_amount_container">
                            <label for="paid_amount" class="form-label">Jumlah Dibayar</label>
                            <input type="number" class="form-control" id="paid_amount" name="paid_amount" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Checkout & Cetak Invoice</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let cart = [];
let allProducts = [];

// Function to format price in Rupiah
function formatRupiah(number) {
    return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Load all products on page load
window.addEventListener('load', function() {
    loadProducts();
});

function loadProducts() {
    fetch(`{{ route('cashier.get-products') }}`)
        .then(response => response.json())
        .then(data => {
            allProducts = data;
            displayProducts(allProducts);
        });
}

document.getElementById('product-search').addEventListener('input', function() {
    const query = this.value.trim();

    if (query.length > 1) {
        // Use search API for filtered results
        fetch(`{{ route('cashier.search-products') }}?q=${query}`)
            .then(response => response.json())
            .then(data => {
                displayProducts(data, true);
            });
    } else {
        // Show all products when search is empty
        displayProducts(allProducts);
    }
});

function displayProducts(products, isSearchResult = false) {
    const container = document.getElementById('all-products');

    if (products.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-muted">Tidak ada produk tersedia</p></div>';
        return;
    }

    let html = '';
    products.forEach(product => {
        const imageHtml = product.image
            ? `<img src="/storage/${product.image}" class="card-img-top" alt="${product.name}" style="height: 150px; object-fit: cover;">`
            : `<div class="bg-light d-flex align-items-center justify-content-center" style="height: 150px;"><span class="text-muted">Tidak ada gambar</span></div>`;

        html += `
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100">
                    ${imageHtml}
                    <div class="card-body">
                        <h6 class="card-title">${product.name}</h6>
                        <p class="card-text">
                            <small class="text-muted">Kode: ${product.sku}</small><br>
                            <small class="text-muted">Kategori: ${product.category ? product.category.name : 'N/A'}</small><br>
                            <strong class="text-primary">${formatRupiah(product.selling_price)}</strong><br>
                            <small class="text-success">Stok: ${product.stock}</small>
                        </p>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <button class="btn btn-outline-secondary btn-circle" onclick="decreaseQuantity(${product.id})">-</button>
                            <span class="mx-2 fw-bold" id="quantity-${product.id}">${cart.find(item => item.id === product.id)?.quantity || 0}</span>
                            <button class="btn btn-primary btn-circle" onclick="addToCart(${product.id}, '${product.name.replace(/'/g, "\\'")}', ${product.selling_price})">+</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function addToCart(id, name, price) {
    // Always make AJAX call to decrease stock
    fetch(`{{ route('cashier.add-to-cart') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ product_id: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Check if product is already in cart
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCart();
            // Reload products to update stock display
            loadProducts();
        } else {
            alert(data.message || 'Failed to add to cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while adding to cart');
    });
}

function updateCart() {
    let cartHtml = '';
    let total = 0;
    cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        cartHtml += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>${item.name} x ${item.quantity}</span>
                <div>
                    <span>${formatRupiah(subtotal)}</span>
                    <button class="btn btn-sm btn-danger ms-2" onclick="removeFromCart(${index})">X</button>
                </div>
            </div>
        `;
    });

    if (cart.length === 0) {
        cartHtml = '<p class="text-muted">Keranjang kosong</p>';
    }

    document.getElementById('cart-items').innerHTML = cartHtml;
    document.getElementById('total-amount').textContent = formatRupiah(total);
    document.getElementById('cart-data').value = JSON.stringify(cart);
}

function decreaseQuantity(id) {
    const existing = cart.find(item => item.id === id);
    if (!existing || existing.quantity <= 0) return;

    // Make AJAX call to increment stock back by 1
    fetch(`{{ route('cashier.remove-from-cart') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ product_id: id, quantity: 1 })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            existing.quantity--;
            if (existing.quantity <= 0) {
                cart = cart.filter(item => item.id !== id);
            }
            updateCart();
            // Reload products to update stock and quantity display
            loadProducts();
        } else {
            alert(data.message || 'Failed to decrease quantity');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while decreasing quantity');
    });
}

function removeFromCart(index) {
    const item = cart[index];
    // Make AJAX call to increment stock back
    fetch(`{{ route('cashier.remove-from-cart') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ product_id: item.id, quantity: item.quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart.splice(index, 1);
            updateCart();
            // Reload products to update stock display
            loadProducts();
        } else {
            alert(data.message || 'Failed to remove from cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while removing from cart');
    });
}

function togglePaidAmount() {
    const paymentMethod = document.getElementById('payment_method').value;
    const paidAmountContainer = document.getElementById('paid_amount_container');
    const paidAmountInput = document.getElementById('paid_amount');

    if (paymentMethod === 'cash') {
        paidAmountContainer.style.display = 'block';
        paidAmountInput.required = true;
    } else {
        paidAmountContainer.style.display = 'none';
        paidAmountInput.required = false;
        paidAmountInput.value = '';
    }
}

// Initialize on page load
window.addEventListener('load', function() {
    loadProducts();
    togglePaidAmount(); // Set initial state
});
</script>
@endsection
