@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<style>
    /* Styling Kartu Statistik Transaksi */
    .stat-card {
        background: white; border-radius: 15px; border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .icon-circle {
        width: 50px; height: 50px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    
    /* Tabel Styling */
    .table-transaksi thead th {
        background-color: #F3F4F6; border: none; color: #6B7280;
        text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;
    }
    .table-transaksi tbody td { vertical-align: middle; padding: 1rem; border-bottom: 1px solid #F3F4F6; }
    .invoice-id { color: #8B5E3C; font-weight: 600; text-decoration: none; }

    /* Modal Styling */
    .modal-header-custom {
        background: linear-gradient(to right, #603C2C, #8B5E3C);
        color: white; border-radius: 20px 20px 0 0; border: none;
    }
    .receipt-box {
        border: 1px solid #E5E7EB; border-radius: 12px; padding: 1.5rem; background-color: #FAFAFA;
    }
    .btn-print { border: 1px solid #D1D5DB; color: #374151; border-radius: 8px; font-weight: 600; }
    .btn-email { background: #8B5E3C; color: white; border-radius: 8px; font-weight: 600; border: none; }
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-success bg-opacity-10 text-success me-3"><i class="fas fa-wallet"></i></div>
                    <div>
                        <small class="text-muted d-block">Total Penjualan Hari Ini</small>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary me-3"><i class="fas fa-check-double"></i></div>
                    <div>
                        <small class="text-muted d-block">Transaksi Sukses Hari Ini</small>
                        <h4 class="fw-bold mb-0">{{ $jumlahTransaksiHariIni }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning me-3"><i class="fas fa-shopping-cart"></i></div>
                    <div>
                        <small class="text-muted d-block">Rata-rata Order Hari Ini</small>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($rataRataOrder ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div class="row g-3 mb-4">
            <div class="col-md-9">
                <form action="{{ route('transaksi.index') }}" method="GET" class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari No. Invoice atau Kasir..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-dark px-4">Cari</button>
                </form>
            </div>
            <div class="col-md-3 text-end">
                <select class="form-select">
                    <option>Semua Status</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-transaksi align-middle">
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $trx)
                    <tr>
                        <td><span class="invoice-id">#TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                        <td>{{ $trx->created_at->format('H:i A') }}</td>
                        <td>
                            <strong>{{ $trx->nama_pembeli ?? 'Guest' }}</strong><br>
                            <small class="text-muted">{{ $trx->member ? 'Member' : 'Umum' }}</small>
                        </td>
                        <td>{{ $trx->nama_kasir }}</td>
                        <td><strong>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-light btn-sm rounded-circle btn-detail" 
                                data-bs-toggle="modal" data-bs-target="#modalDetailTransaksi"
                                data-invoice="#TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}" 
                                data-date="{{ $trx->created_at->translatedFormat('d M Y, H:i') }}"
                                data-kasir="{{ $trx->nama_kasir }}" 
                                data-member="{{ $trx->nama_pembeli ?? 'Guest' }} {{ $trx->member ? '('.$trx->member->email.')' : '' }}"
                                data-items='@json($trx->details->map(function($d){ return ["name"=>$d->product->title, "qty"=>$d->jumlah_pembelian, "price"=>$d->product->price]; }))'
                                data-subtotal="{{ $trx->total_harga }}" 
                                data-promo="0" 
                                data-total="{{ number_format($trx->total_harga, 0, ',', '.') }}">
                                <i class="fas fa-eye text-muted"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-receipt fa-3x mb-3 opacity-25"></i><br>
                            Belum ada transaksi yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transaksis->links() }}
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetailTransaksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header modal-header-custom p-4 position-relative">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Detail Transaksi</h5>
                    <small id="txt-invoice-date">#INV-00000 - 00 Jan 2000, 00:00</small>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="receipt-box mb-4">
                    <div id="list-items"></div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span id="txt-subtotal">Rp 0</span></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Promo</span><span class="text-danger" id="txt-promo">-Rp 0</span></div>
                    <div class="d-flex justify-content-between mt-2"><h5 class="fw-bold text-brown">Total Bayar</h5><h5 class="fw-bold text-brown" id="txt-total">Rp 0</h5></div>
                </div>

                <div class="small text-muted mb-4">
                    <div class="mb-1">Kasir: <span id="txt-kasir" class="text-dark fw-bold"></span></div>
                    <div class="mb-1">Member/Pelanggan: <span id="txt-member" class="text-dark fw-bold"></span></div>
                </div>

                <div class="row g-2">
                    <div class="col-6"><button class="btn btn-print w-100 py-2"><i class="fas fa-print me-2"></i> Cetak Ulang</button></div>
                    <div class="col-6"><button class="btn btn-email w-100 py-2"><i class="fas fa-paper-plane me-2"></i> Kirim Email</button></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modalDetailTransaksi');
        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            // Extract data from attributes
            const invoice = button.getAttribute('data-invoice');
            const date = button.getAttribute('data-date');
            const items = JSON.parse(button.getAttribute('data-items'));
            
            // Set Headers
            document.getElementById('txt-invoice-date').textContent = `${invoice} - ${date}`;
            document.getElementById('txt-kasir').textContent = button.getAttribute('data-kasir');
            document.getElementById('txt-member').textContent = button.getAttribute('data-member');
            
            // Render Items
            let htmlItems = '';
            items.forEach(item => {
                htmlItems += `
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <div class="fw-bold">${item.qty}x ${item.name}</div>
                        <small class="text-muted">@ ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                    </div>
                    <div class="fw-bold text-dark">Rp ${new Intl.NumberFormat('id-ID').format(item.qty * item.price)}</div>
                </div>`;
            });
            document.getElementById('list-items').innerHTML = htmlItems;
            
            // Set Totals
            document.getElementById('txt-subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(button.getAttribute('data-subtotal'));
            document.getElementById('txt-promo').textContent = '-Rp ' + new Intl.NumberFormat('id-ID').format(button.getAttribute('data-promo'));
            document.getElementById('txt-total').textContent = 'Rp ' + button.getAttribute('data-total');
        });
    });
</script>
@endsection