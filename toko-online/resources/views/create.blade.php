<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Rangga - Tambah Karyawan Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4 py-3">
        <a class="navbar-brand mb-0 h1" href="{{ route('pegawai.index') }}">PT. Rangga</a>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0">Tambah Karyawan Baru</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('pegawai.create') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input
                                    type="text"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    id="nama"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Ex: Budi Santoso"
                                    required
                                >
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="posisi" class="form-label">Posisi / Jabatan</label>
                                <select
                                    class="form-select @error('posisi') is-invalid @enderror"
                                    id="posisi"
                                    name="posisi"
                                    required
                                >
                                    <option value="" selected disabled>Pilih Posisi</option>
                                    <option value="Project Manager" {{ old('posisi') == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                                    <option value="Software Engineer" {{ old('posisi') == 'Software Engineer' ? 'selected' : '' }}>Software Engineer</option>
                                    <option value="UI/UX Designer" {{ old('posisi') == 'UI/UX Designer' ? 'selected' : '' }}>UI/UX Designer</option>
                                    <option value="HRD" {{ old('posisi') == 'HRD' ? 'selected' : '' }}>HRD</option>
                                    <option value="Finance" {{ old('posisi') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                </select>
                                @error('posisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="gaji" class="form-label">Gaji (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        class="form-control @error('gaji') is-invalid @enderror"
                                        id="gaji"
                                        name="gaji"
                                        value="{{ old('gaji') }}"
                                        placeholder="Ex: 5000000"
                                        required
                                    >
                                    @error('gaji')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
