@extends('layouts.app')
@section('title', 'Buat Transaksi Baru')
@section('page-title', 'Buat Transaksi Baru')

@push('styles')
<style>
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; max-height: 60vh; overflow-y: auto; padding-right: 10px; }
    .product-card { cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; border: 1px solid #eee; border-radius: 12px; overflow: hidden; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); }
    .product-card img { height: 100px; object-fit: cover; }
    .bill-item { border-bottom: 1px solid #eee; }
    .bill-item:last-child { border-bottom: none; }
    .bill-details { background-color: #f8f9fa; border-radius: 0.75rem; border: 1px solid #eee; }
    .nav-pills .nav-link { color: #8B5E3C; font-weight: 600; border-radius: 50px; margin-right: 5px; }
    .nav-pills .nav-link.active { background: linear-gradient(to bottom, #603C2C, #C67C5A); color: white; }
    
    /* Style khusus dropdown member */
    .select-member { border-left: 4px solid #8B5E3C; }
</style>
@endpush

@section('content')
<form action="{{ route('transaksi.store') }}" method="POST" id="transaction-form">
    @csrf
    <div class="row">
        {{-- Kolom Kiri: Pilihan Menu --}}
        <div class="col-lg-7 mb-4">
            <div class="content-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pilih Menu</h5>
                    <span class="badge bg-light text-dark border">{{ count($products) }} Menu Tersedia</span>
                </div>
                
                {{-- Kategori Filter --}}
                <div class="nav nav-pills mb-3" id="category-filter">
                    <button class="nav-link active" type="button" data-category-id="all">Semua Menu</button>
                    @foreach($categories as $category)
                        <button class="nav-link" type="button" data-category-id="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>

                {{-- Grid Produk --}}
                <div class="product-grid">
                    @forelse($products as $product)
                        <div class="card product-card" data-category-id="{{ $product->product_category_id }}" onclick="addToBill({{ $product->id }}, '{{ $product->title }}', {{ $product->price }}, '{{ asset('storage/images/' . $product->image) }}')">
                            <img src="{{ asset('storage/images/' . $product->image) }}" class="card-img-top" onerror="this.src='https://placehold.co/200x150?text=No+Image'">
                            <div class="card-body p-2">
                                <h6 class="card-title small fw-bold mb-1 text-truncate">{{ $product->title }}</h6>
                                <p class="card-text small text-success fw-bold mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center w-100 py-5">
                            <p class="text-muted">Tidak ada produk yang tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Tagihan --}}
        <div class="col-lg-5 mb-4">
            <div class="content-card h-100 d-flex flex-column">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h5 class="fw-bold mb-0">Detail Tagihan</h5>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                        <i class="fas fa-history me-1"></i> Riwayat
                    </a>
                </div>

                <div class="row g-2">
                    <div class="col-md-6 mb-3">
                        <label for="nama_kasir" class="form-label fw-semibold small">NAMA KASIR</label>
                        <input type="text" class="form-control form-control-sm" id="nama_kasir" name="nama_kasir" value="Admin Mofu" required>
                    </div>

                    {{-- DROPDOWN MEMBER --}}
                    <div class="col-md-6 mb-3">
                        <label for="member_id" class="form-label fw-semibold small text-primary">MEMBER (LOYALTY)</label>
                        <select class="form-select form-select-sm select-member" id="member_id" name="member_id">
                            <option value="">-- Bukan Member --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" data-name="{{ $member->name }}">
                                    {{ $member->name }} ({{ $member->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama_pembeli" class="form-label fw-semibold small">NAMA PEMBELI</label>
                    <input type="text" class="form-control form-control-sm" id="nama_pembeli" name="nama_pembeli" placeholder="Masukkan nama pembeli...">
                </div>

                <hr class="my-2">
                
                <div id="bill-items" class="flex-grow-1" style="overflow-y: auto; max-height: 25vh; min-height: 150px;">
                    <p class="text-center text-muted mt-5 small">Belum ada item dipilih.</p>
                </div>

                <div class="bill-details p-3 mt-auto">
                    <div class="d-flex justify-content-between mb-1 small text-muted">
                        <span>Subtotal:</span>
                        <span id="subtotal-display">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold mb-3 border-top pt-2">
                        <span class="fs-5">Total:</span>
                        <span id="grand-total" class="fs-5 text-primary">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label for="metode_pembayaran" class="form-label fw-semibold small">METODE PEMBAYARAN</label>
                        <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                            <option value="Cash">Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Card">Kartu (Card)</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark fw-bold py-2 rounded-3 shadow-sm" id="btn-proses" disabled>
                            PROSES TRANSAKSI
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let bill = {};
        const billItemsContainer = document.getElementById('bill-items');
        const grandTotalEl = document.getElementById('grand-total');
        const subtotalEl = document.getElementById('subtotal-display');
        const btnProses = document.getElementById('btn-proses');
        const memberSelect = document.getElementById('member_id');
        const inputNamaPembeli = document.getElementById('nama_pembeli');

        // Logic: Jika member dipilih, otomatis isi nama pembeli
        memberSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const memberName = selectedOption.getAttribute('data-name');
            if (memberName) {
                inputNamaPembeli.value = memberName;
            }
        });

        window.addToBill = function(id, title, price, image) {
            if (bill[id]) {
                bill[id].jumlah++;
            } else {
                bill[id] = { id, title, price, image, jumlah: 1 };
            }
            renderBill();
        }

        window.updateQuantity = function(id, amount) {
            if (bill[id]) {
                bill[id].jumlah += amount;
                if (bill[id].jumlah <= 0) {
                    delete bill[id];
                }
            }
            renderBill();
        }

        function renderBill() {
            billItemsContainer.innerHTML = '';
            let grandTotal = 0;
            let formInputs = '';
            const productIds = Object.keys(bill);

            if (productIds.length === 0) {
                billItemsContainer.innerHTML = '<p class="text-center text-muted mt-5 small">Belum ada item dipilih.</p>';
                btnProses.disabled = true;
            } else {
                btnProses.disabled = false;
                productIds.forEach((id, index) => {
                    const item = bill[id];
                    grandTotal += item.price * item.jumlah;
                    const itemHtml = `
                        <div class="d-flex align-items-center py-2 bill-item">
                            <img src="${item.image}" width="40" height="40" class="rounded me-3" style="object-fit: cover;">
                            <div class="flex-grow-1">
                                <p class="fw-bold small mb-0">${item.title}</p>
                                <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" onclick="updateQuantity(${id}, -1)">-</button>
                                <span class="mx-2 fw-bold small">${item.jumlah}</span>
                                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" onclick="updateQuantity(${id}, 1)">+</button>
                            </div>
                        </div>`;
                    billItemsContainer.innerHTML += itemHtml;
                    formInputs += `<input type="hidden" name="products[${index}][id]" value="${item.id}">`;
                    formInputs += `<input type="hidden" name="products[${index}][jumlah]" value="${item.jumlah}">`;
                });
                
                // Bersihkan input hidden lama agar tidak dobel
                document.querySelectorAll('.hidden-products').forEach(el => el.remove());
                
                // Tambahkan input hidden baru di dalam form
                const hiddenContainer = document.createElement('div');
                hiddenContainer.className = 'hidden-products';
                hiddenContainer.innerHTML = formInputs;
                document.getElementById('transaction-form').appendChild(hiddenContainer);
            }
            
            grandTotalEl.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
            subtotalEl.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }

        // Filter Kategori
        const filterButtons = document.querySelectorAll('#category-filter .nav-link');
        const productCards = document.querySelectorAll('.product-card');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const categoryId = this.dataset.categoryId;
                productCards.forEach(card => {
                    if (categoryId === 'all' || card.dataset.categoryId === categoryId) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection