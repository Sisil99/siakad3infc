<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6"><h3 class="mb-0">Ganti Password</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ganti Password</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="card card-primary card-outline"> 
                        <div class="card-header">
                            <h3 class="card-title fw-bold">
                                <i class="bi bi-key-fill me-2"></i> Ubah Kata Sandi
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    title="Remove"
                                >
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            </div>
                        <div class="card-body">
                            <form method="POST" action="proses_ganti_password.php"> 
                                <div class="mb-3">
                                    <label for="pwdLama" class="form-label">Password Lama</label>
                                    <input type="password" id="pwdLama" name="pwdLama" required class="form-control" placeholder="Masukkan password lama Anda">
                                </div>

                                <div class="mb-3">
                                    <label for="pwdBaru1" class="form-label">Password Baru</label>
                                    <input type="password" id="pwdBaru1" name="pwdBaru1" required class="form-control" placeholder="Masukkan password baru">
                                </div>

                                <div class="mb-4">
                                    <label for="pwdBaru2" class="form-label">Ulangi Password Baru</label>
                                    <input type="password" id="pwdBaru2" name="pwdBaru2" required class="form-control" placeholder="Ulangi password baru">
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="btnsimpan" class="btn btn-primary btn-lg">
                                        <i class="bi bi-save-fill me-2"></i> Simpan Password
                                    </button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>