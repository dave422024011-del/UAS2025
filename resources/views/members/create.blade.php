<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Member - Mofu Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #F3F4F6; font-family: sans-serif; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .form-label { font-weight: 600; color: #555; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #10B981; box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25); }
        .btn-save { background-color: #10B981; color: white; border-radius: 10px; padding: 10px 30px; border: none; font-weight: 600; }
        .btn-save:hover { background-color: #059669; }
        .btn-back { background-color: #E5E7EB; color: #374151; border-radius: 10px; padding: 10px 20px; text-decoration: none; font-weight: 600; }
        .btn-back:hover { background-color: #D1D5DB; color: #111827; }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">Tambah Member Baru</h3>
                    <a href="{{ route('members.index') }}" class="btn-back"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                </div>

                <div class="card card-custom p-4">
                    <form action="{{ route('members.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso">
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email (Opsional)</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="budi@email.com">
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label">No. HP / WhatsApp</label>
                                <input type="number" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxx">
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Member</label>
                            <select class="form-select" name="status">
                                <option value="Active" selected>Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-save shadow-sm">SIMPAN DATA</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>