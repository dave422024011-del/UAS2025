@extends('layouts.app')

{{-- Mengubah Judul Header jadi "Member" --}}
@section('title', 'Member')

@section('content')

<style>
    /* Style Kartu Statistik */
    .stat-card {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }
    .stat-card:hover { transform: translateY(-5px); }
    
    /* Style Search Bar */
    .search-input {
        border-radius: 50px;
        padding-left: 45px;
        border: 1px solid #ddd;
        height: 45px;
    }
    .search-container { position: relative; }
    .search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
    }

    /* Tabel Custom */
    .table-custom th {
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
    }
    .table-custom td {
        vertical-align: middle;
        padding: 15px 10px;
        color: #555;
    }
    
    /* Status Badges */
    .status-active { color: #10B981; font-weight: 600; }
    .status-inactive { color: #EF4444; font-weight: 600; }
    
    /* Tombol Mata (View Detail) */
    .btn-view-detail {
        background: #F3F4F6;
        color: #6B7280;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-view-detail:hover {
        background: #E5E7EB;
        color: #111827;
        transform: scale(1.1);
    }
</style>

<div class="container-fluid">
    
    <div class="row mb-4 mt-4">
        <div class="col-md-4">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Total Member</span>
                    <i class="fas fa-arrow-up-right-from-square small text-muted"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end mt-3">
                    <h2 class="mb-0 fw-bold">{{ $totalMembers }}</h2>
                    <i class="fas fa-users fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Member baru (bulan ini)</span>
                    <i class="fas fa-arrow-up-right-from-square small text-muted"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end mt-3">
                    <h2 class="mb-0 fw-bold">{{ $newMembersThisMonth }}</h2>
                    <i class="fas fa-user-plus fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Top Spender</span>
                    <i class="fas fa-arrow-up-right-from-square small text-muted"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end mt-3">
                    <div>
                        @if($topSpender)
                            <h4 class="mb-0 fw-bold">{{ $topSpender->name }}</h4>
                            <small class="text-warning"><i class="fas fa-star"></i> {{ $topSpender->points }} Pts</small>
                        @else
                            <h4 class="mb-0 fw-bold">0</h4>
                        @endif
                    </div>
                    <i class="fas fa-star fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        
        <div class="row mb-4">
            <div class="col-12">
                <form action="{{ route('members.index') }}" method="GET">
                    <div class="search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" class="form-control search-input" 
                               placeholder="cari nama, email, no telp" value="{{ request('search') }}">
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-custom align-middle">
                <thead>
                    <tr>
                        <th width="30%">Member Info</th>
                        <th>Kontak</th>
                        <th class="text-center">Point</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $member->name }}</div>
                            <small class="text-muted">{{ $member->email ?? '-' }}</small>
                        </td>
                        <td>{{ $member->phone }}</td>
                        <td class="text-center"><span class="fw-bold">{{ $member->points }}</span></td>
                        <td>
                            @if($member->status == 'Active')
                                <span class="status-active"><i class="fas fa-check-circle me-1"></i>Active</span>
                            @else
                                <span class="status-inactive"><i class="fas fa-times-circle me-1"></i>Inactive</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            <button type="button" class="btn-view-detail"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#detailMemberModal"
                                    data-name="{{ $member->name }}"
                                    data-email="{{ $member->email ?? '-' }}"
                                    data-phone="{{ $member->phone }}"
                                    data-points="{{ $member->points }}"
                                    data-joined="{{ $member->created_at->translatedFormat('d F Y') }}"
                                    title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fa-3x mb-3 text-secondary opacity-25"></i><br>
                            Data Member belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $members->firstItem() }} - {{ $members->lastItem() }} dari {{ $members->total() }} data
            </small>
            <div>{{ $members->links() }}</div>
        </div>

    </div>
</div>

<div class="modal fade" id="detailMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            
            <div class="position-absolute top-0 end-0 p-3" style="z-index: 10;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 text-center">
                
                <div class="d-flex justify-content-center mb-3">
                    <div id="modalAvatar" class="d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                         style="width: 80px; height: 80px; border-radius: 50%; background-color: #8B5E3C; font-size: 2rem;">
                    </div>
                </div>

                <h4 class="fw-bold mb-1" id="modalName">Nama Member</h4>
                <p class="text-muted small mb-4">Member sejak <span id="modalJoined">...</span></p>

                <div class="p-3 mb-4" style="background-color: #D1FAE5; border-radius: 15px; border: 1px solid #10B981;">
                    <span class="d-block text-uppercase fw-bold text-success small mb-1" style="letter-spacing: 1px;">TOTAL POIN AKTIF</span>
                    <h1 class="fw-bold text-success mb-0" id="modalPoints">0</h1>
                    <small class="text-success fw-bold">Setara Rp <span id="modalRupiah">0</span></small>
                </div>

                <div class="text-start">
                    <div class="mb-3">
                        <label class="small text-muted fw-bold mb-1">NOMOR HP</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-phone text-success"></i></span>
                            <input type="text" id="modalPhone" class="form-control border-start-0 bg-white" readonly>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="small text-muted fw-bold mb-1">EMAIL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-primary"></i></span>
                            <input type="text" id="modalEmail" class="form-control border-start-0 bg-white" readonly>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var detailModal = document.getElementById('detailMemberModal');
        
        detailModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            
            var name = button.getAttribute('data-name');
            var email = button.getAttribute('data-email');
            var phone = button.getAttribute('data-phone');
            var points = button.getAttribute('data-points');
            var joined = button.getAttribute('data-joined');

            var rupiah = new Intl.NumberFormat('id-ID').format(points * 100);

            document.getElementById('modalName').textContent = name;
            document.getElementById('modalEmail').value = email;
            document.getElementById('modalPhone').value = phone;
            document.getElementById('modalPoints').textContent = points;
            document.getElementById('modalJoined').textContent = joined;
            document.getElementById('modalRupiah').textContent = rupiah;

            var initial = name.charAt(0).toUpperCase();
            document.getElementById('modalAvatar').textContent = initial;
        });
    });
</script>

@endsection