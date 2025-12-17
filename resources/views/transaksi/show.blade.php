@extends('layouts.app')
@section('title', 'Detail Transaksi #' . $transaksi->id)
@section('page-title', 'Detail Transaksi')

@push('styles')
<style>
    /* Styling Halaman Detail yang Elegan */
    .receipt-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .receipt-header {
        background: linear-gradient(135deg, #603C2C, #8B5E3C);
        color: white;
        padding: 2rem;
    }
    .detail-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #8B5E3C;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.2rem;
    }
    .detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
    }
    .item-table thead th {
        background-color: #f8f9fa;
        color: #8B5E3C;
        border-bottom: 2px solid #eee;
        font-size: 0.85rem;
    }
    .grand-total-box {
        background-color: #fcf8f6;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px dashed #C67C5A;
    }
    @media print {
        .btn-no-print { display: none; }
        .sidebar { display: none; }
        .receipt-container { box-shadow: none; border: none; }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="receipt-container">
        {{-- Header Nota --}}
        <div class="receipt-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1">Mofu Cafe</h3>
                <p class="mb-0 opacity-75">ID Transaksi: #TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="text-end">
                <p class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d F Y') }}</p>
                <p class="mb-0 opacity-75">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('H:i A') }}</p>
            </div>
        </div>

        <div class="p-4 p-md-5">
            {{-- Info Kasir & Pembeli --}}
            <div class="row mb-5 g-4">
                <div class="col-6 col-md-3">
                    <p class="detail-label"><i class="fas fa-user-tie me-1"></i> Kasir</p>
                    <p class="detail-value mb-0">{{ $transaksi->nama_kasir }}</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="detail-label"><i class="fas fa-user me-1"></i> Pelanggan</p>
                    <p class="detail-value mb-0">{{ $transaksi->member ? $transaksi->member->name : ($transaksi->nama_pembeli ?? 'Guest') }}</p>
                    <span class="badge {{ $transaksi->member ? 'bg-success' : 'bg-secondary' }} btn-xs">
                        {{ $transaksi->member ? 'Member' : 'Non-Member' }}
                    </span>
                </div>
                <div class="col-6 col-md-3">
                    <p class="detail-label"><i class="fas fa-credit-card me-1"></i> Pembayaran</p>
                    <p class="detail-value mb-0">{{ $transaksi->metode_pembayaran }}</p>
                </div>
                <div class="col-6 col-md-3 text-md-end">
                    <p class="detail-label"><i class="fas fa-coins me-1"></i> Poin Didapat</p>
                    <p class="detail-value text-success mb-0">+ {{ floor($transaksi->total_harga / 10000) }} Poin</p>
                </div>
            </div>

            {{-- Tabel Pesanan --}}
            <div class="table-responsive mb-4">
                <table class="table item-table align-middle">
                    <thead>
                        <tr>
                            <th width="50%">NAMA MENU</th>
                            <th class="text-center">QTY</th>
                            <th class="text-end">HARGA</th>
                            <th class="text-end">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->details as $detail)
                        <tr>
                            <td>
                                <span class="fw-bold text-dark">{{ $detail->product->title ?? 'Menu Dihapus' }}</span>
                            </td>
                            <td class="text-center">{{ $detail->jumlah_pembelian }}</td>
                            <td class="text-end text-muted">Rp {{ number_format($detail->product->price ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Total --}}
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="grand-total-box">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Pajak (0%)</span>
                            <span class="fw-bold">Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="fw-bold mb-0" style="color: #603C2C;">TOTAL BAYAR</h4>
                            <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex justify-content-between mt-5 btn-no-print">
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <div>
                    <button onclick="window.print()" class="btn btn-dark px-4 rounded-pill me-2">
                        <i class="fas fa-print me-2"></i> Cetak Struk
                    </button>
                    <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-app-primary px-4 rounded-pill text-white">
                        <i class="fas fa-pencil-alt me-2"></i> Edit Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection