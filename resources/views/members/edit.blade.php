<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - Mofu Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #F3F4F6; font-family: sans-serif; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .form-label { font-weight: 600; color: #555; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #3B82F6; box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25); } /* Biru untuk Edit */
        .btn-update { background-color: #3B82F6; color: white; border-radius: 10px; padding: 10px 30px; border: none; font-weight: 600; }
        .btn-update:hover { background-color: #2563EB; }
        .btn-back { background-color: #E5E7EB; color: #374151; border-radius: 10px; padding: 10px 20px; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">Edit Data Member</h3>
                    <a href="{{ route('members.index') }}" class="btn-back"><i class="fas fa-arrow-left me-2"></i>Batal</a>
                </div>

                <div class="card card-custom p-4">
                    <form action="{{ route('members.update', $member->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $member->name) }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $member->email) }}">
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label">No. HP</label>
                                <input type="number" class="form-control" name="phone" value="{{ old('phone', $member->phone) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Status Member</label>
                                <select class="form-select" name="status">
                                    <option value="Active" {{ $member->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ $member->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Jumlah Poin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-star text-warning"></i></span>
                                    <input type="number" class="form-control border-start-0 ps-0" name="points" value="{{ old('points', $member->points) }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-update shadow-sm">UPDATE DATA</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>