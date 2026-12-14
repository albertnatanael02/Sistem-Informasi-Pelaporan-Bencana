<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jenis Bencana - SIPD Bencana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-master.css') }}" rel="stylesheet">
    
</head>
<body>

<aside class="sidebar">
    <div>
        <div class="sidebar-brand">
            <div class="logo-circle">
                <i class="bi bi-exclamation-triangle-fill text-white fs-5"></i>
            </div>
            <div>
                <div class="fw-bold fs-6 lh-1">SIPD Bencana</div>
                <div class="text-white-50 mt-1" style="font-size: 0.68rem;">
                    Sistem Informasi Pelaporan & Penanganan Bencana
                </div>
            </div>
        </div>

        <ul class="nav-menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.petugas.index') }}"><i class="bi bi-person-badge"></i> Data Petugas</a></li>
            <li><a href="{{ route('admin.masyarakat.index') }}"><i class="bi bi-people"></i> Data Masyarakat (NIK)</a></li>
            <li><a href="{{ url('/admin/wilayah') }}"><i class="bi bi-geo-alt"></i> Data Wilayah</a></li>
            <li><a href="{{ route('admin.jenis-bencana.index') }}" class="active"><i class="bi bi-exclamation-octagon"></i> Jenis Bencana</a></li>
            <li><a href="{{ url('/admin/sekolah') }}"><i class="bi bi-building"></i> Data Sekolah</a></li>
            <li><a href="{{ route('riwayat.index') }}"><i class="bi bi-clock-history"></i> Riwayat Laporan</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="px-3 mb-3">
            <div class="text-white-50" style="font-size: 0.72rem;">Hak Akses Sistem</div>
            <div class="small fw-semibold text-white"><i class="bi bi-shield-check me-1 text-info"></i> Administrator Pusat</div>
        </div>
        <ul class="nav-menu p-0">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link-btn text-danger-emphasis">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <button type="button"
            class="btn btn-light border-0 bg-transparent d-flex align-items-center gap-3 text-start py-1 px-2 rounded-3"
            data-bs-toggle="modal"
            data-bs-target="#modalEditAdmin"
            title="Klik untuk edit profil & password admin">
            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div class="lh-sm">
                <div class="fw-bold text-dark small">
                    {{ session('nama') ?? auth()->user()->nama_admin ?? 'Administrator' }}
                    <i class="bi bi-pencil-fill text-muted ms-1" style="font-size: 0.65rem;"></i>
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">Administrator Sistem</div>
            </div>
        </button>
    </header>

    <main class="content-area">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Pengelolaan Master Jenis Bencana</h4>
            <p class="text-muted small mb-0">Kelola daftar kategori serta jenis kejadian bencana dan tandai kejadian yang berkaitan dengan program MBG (sekolah).</p>
        </div>

        <div class="card-sipd mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Tambah Jenis Bencana Baru</h6>

            @if(session('success'))
                <div class="alert alert-success py-2 small"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.jenis-bencana.store') }}">
                @csrf
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Kategori Bencana <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori_list as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small fw-semibold text-secondary">Nama Jenis Bencana <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bencana" value="{{ old('nama_bencana') }}" class="form-control" placeholder="Contoh: Banjir Bandang, Keracunan MBG" required>
                    </div>

                    <div class="col-md-3">
                        <div class="form-check form-switch p-2 ps-5 bg-light border rounded-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="jika_mbg" name="jika_mbg" value="1" {{ old('jika_mbg') ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-dark" for="jika_mbg">
                                Kasus MBG (Sekolah)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size: 0.75rem;">
                        <i class="bi bi-info-circle me-1"></i>Jika opsi <b>Kasus MBG</b> aktif, pelapor wajib memilih lokasi sekolah terdampak.
                    </span>
                    <button type="submit" class="btn btn-sipd px-4">
                        <i class="bi bi-save me-2"></i>Simpan Jenis Bencana
                    </button>
                </div>
            </form>
        </div>

        <div class="card-sipd">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i>Daftar Jenis Bencana Terdaftar</h6>

                <form method="GET" action="{{ route('admin.jenis-bencana.index') }}" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="cari" class="form-control" placeholder="Cari nama bencana atau kategori..." value="{{ $cari }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        @if($cari !== '')
                            <a href="{{ route('admin.jenis-bencana.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Kategori Bencana</th>
                            <th>Nama Jenis Bencana</th>
                            <th>Terkait MBG / Sekolah</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftar_jenis as $index => $jb)
                            <tr>
                                <td class="text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                        {{ $jb->nama_kategori }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-dark">{{ $jb->nama_bencana }}</td>
                                <td>
                                    @if($jb->jika_mbg)
                                        <span class="badge bg-warning bg-opacity-25 text-dark px-2 py-1">
                                            <i class="bi bi-building-exclamation me-1 text-warning"></i>Ya (Wajib Pilih Sekolah)
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">Tidak (Umum)</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit-jenis"
                                            title="Edit Jenis Bencana"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditJenisBencana"
                                            data-url="{{ route('admin.jenis-bencana.update', $jb->id_jenis_bencana) }}"
                                            data-kategori="{{ $jb->id_kategori }}"
                                            data-nama="{{ $jb->nama_bencana }}"
                                            data-mbg="{{ $jb->jika_mbg ? '1' : '0' }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form method="POST" action="{{ route('admin.jenis-bencana.destroy', $jb->id_jenis_bencana) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jenis bencana {{ $jb->nama_bencana }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Jenis Bencana">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Data jenis bencana tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="modalEditJenisBencana" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" id="formEditJenisBencana">
                @csrf
                @method('PUT')
                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Edit Data Jenis Bencana
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Kategori Bencana <span class="text-danger">*</span></label>
                        <select name="id_kategori" id="edit_id_kategori" class="form-select" required>
                            @foreach($kategori_list as $kat)
                                <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Jenis Bencana <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bencana" id="edit_nama_bencana" class="form-control" required>
                    </div>
                    <div class="form-check form-switch p-2 ps-5 bg-light border rounded-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="edit_jika_mbg" name="jika_mbg" value="1">
                        <label class="form-check-label small fw-semibold text-dark" for="edit_jika_mbg">
                            Kasus MBG (Wajib Pilih Sekolah saat Melapor)
                        </label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-sipd px-3">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')
                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="bi bi-person-gear text-primary me-2"></i>Edit Profil Administrator
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap Administrator <span class="text-danger">*</span></label>
                        <input type="text" name="nama_admin" class="form-control form-control-sm"
                               value="{{ session('nama') ?? auth()->user()->nama_admin ?? 'Administrator' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Username Login <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control form-control-sm"
                               value="{{ session('username') ?? auth()->user()->username ?? 'admin' }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" name="password_baru" class="form-control form-control-sm"
                               placeholder="Kosongkan jika tidak ingin mengganti password">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-sipd px-3">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin-jenis-bencana.js') }}"></script>
</body>
</html>
