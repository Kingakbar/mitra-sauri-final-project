@extends('layout.layout_dashboard')
@section('content')
    <!-- CONTENT -->
    <div class="content">

        <!-- ── STAT CARDS ── -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="icon-wrap" style="background:#e8f4ff;">
                        <i class="bi bi-people-fill" style="color:#1a3c5e;"></i>
                    </div>
                    <h3>248</h3>
                    <p>Total Peserta Aktif</p>
                    <div class="trend up"><i class="bi bi-arrow-up-right"></i> +18 bulan ini</div>
                    <div class="deco" style="background:#1a3c5e;"></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="icon-wrap" style="background:#fff8e8;">
                        <i class="bi bi-mortarboard-fill" style="color:#e8a020;"></i>
                    </div>
                    <h3>6</h3>
                    <p>Program Berjalan</p>
                    <div class="trend up"><i class="bi bi-arrow-up-right"></i> 2 baru dibuka</div>
                    <div class="deco" style="background:#e8a020;"></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="icon-wrap" style="background:#edfaf4;">
                        <i class="bi bi-award-fill" style="color:#16a34a;"></i>
                    </div>
                    <h3>1.024</h3>
                    <p>Lulusan Bersertifikat</p>
                    <div class="trend up"><i class="bi bi-arrow-up-right"></i> 95% terserap kerja</div>
                    <div class="deco" style="background:#16a34a;"></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="icon-wrap" style="background:#fff0f0;">
                        <i class="bi bi-briefcase-fill" style="color:#dc2626;"></i>
                    </div>
                    <h3>37</h3>
                    <p>Lowongan Tersedia</p>
                    <div class="trend down"><i class="bi bi-arrow-down-right"></i> -5 dari bulan lalu</div>
                    <div class="deco" style="background:#dc2626;"></div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <!-- CHART PENDAFTAR -->
            <div class="col-lg-7">
                <div class="card-panel h-100">
                    <div class="panel-head">
                        <div>
                            <h6>Pendaftar per Bulan</h6>
                            <span>Jan – Jun 2026</span>
                        </div>
                        <div class="d-flex gap-3 align-items-center" style="font-size:11px; color:var(--brand-muted);">
                            <span><i class="bi bi-circle-fill me-1"
                                    style="color:#1a3c5e;font-size:8px;"></i>Pendaftar</span>
                            <span><i class="bi bi-circle-fill me-1" style="color:#e8a020;font-size:8px;"></i>Lulusan</span>
                        </div>
                    </div>
                    <div class="chart-wrap">
                        <!-- Jan -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:90px;background:#1a3c5e;"></div>
                                <div class="bar" style="height:60px;background:#e8a020;"></div>
                            </div>
                            <span class="label">Jan</span>
                        </div>
                        <!-- Feb -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:110px;background:#1a3c5e;"></div>
                                <div class="bar" style="height:70px;background:#e8a020;"></div>
                            </div>
                            <span class="label">Feb</span>
                        </div>
                        <!-- Mar -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:95px;background:#1a3c5e;"></div>
                                <div class="bar" style="height:80px;background:#e8a020;"></div>
                            </div>
                            <span class="label">Mar</span>
                        </div>
                        <!-- Apr -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:130px;background:#1a3c5e;border:2.5px solid #e8a020;">
                                </div>
                                <div class="bar" style="height:85px;background:#e8a020;"></div>
                            </div>
                            <span class="label" style="font-weight:700;color:#1a3c5e;">Apr</span>
                        </div>
                        <!-- Mei -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:75px;background:#c8d8ea;"></div>
                                <div class="bar" style="height:50px;background:#f5d89c;"></div>
                            </div>
                            <span class="label">Mei</span>
                        </div>
                        <!-- Jun -->
                        <div class="chart-bar-group">
                            <div class="bars">
                                <div class="bar" style="height:55px;background:#c8d8ea;"></div>
                                <div class="bar" style="height:35px;background:#f5d89c;"></div>
                            </div>
                            <span class="label">Jun</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PROGRAM LIST -->
            <div class="col-lg-5">
                <div class="card-panel h-100">
                    <div class="panel-head">
                        <h6>Program Unggulan</h6>
                        <a href="#"
                            style="font-size:12px;color:var(--brand-accent);text-decoration:none;font-weight:600;">Lihat
                            Semua</a>
                    </div>
                    <div class="px-4 pt-2 pb-2">

                        <div class="program-item">
                            <div class="program-icon" style="background:#e8f4ff;"><span>🏨</span></div>
                            <div>
                                <h6>Perhotelan</h6>
                                <p>78 peserta aktif</p>
                                <div class="progress mt-1" style="width:120px;">
                                    <div class="progress-bar" style="width:78%;background:#1a3c5e;"></div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <strong>78</strong>
                                <span>peserta</span>
                            </div>
                        </div>

                        <div class="program-item">
                            <div class="program-icon" style="background:#fff8e8;"><span>🍽️</span></div>
                            <div>
                                <h6>Restoran & F&B</h6>
                                <p>54 peserta aktif</p>
                                <div class="progress mt-1" style="width:120px;">
                                    <div class="progress-bar" style="width:54%;background:#e8a020;"></div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <strong>54</strong>
                                <span>peserta</span>
                            </div>
                        </div>

                        <div class="program-item">
                            <div class="program-icon" style="background:#edfaf4;"><span>🌐</span></div>
                            <div>
                                <h6>Bahasa Inggris</h6>
                                <p>62 peserta aktif</p>
                                <div class="progress mt-1" style="width:120px;">
                                    <div class="progress-bar" style="width:62%;background:#16a34a;"></div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <strong>62</strong>
                                <span>peserta</span>
                            </div>
                        </div>

                        <div class="program-item">
                            <div class="program-icon" style="background:#fff0f5;"><span>🀄</span></div>
                            <div>
                                <h6>Bahasa Mandarin</h6>
                                <p>34 peserta aktif</p>
                                <div class="progress mt-1" style="width:120px;">
                                    <div class="progress-bar" style="width:34%;background:#e74c3c;"></div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <strong>34</strong>
                                <span>peserta</span>
                            </div>
                        </div>

                        <div class="program-item">
                            <div class="program-icon" style="background:#f5f0ff;"><span>🍸</span></div>
                            <div>
                                <h6>Bar & Bartending</h6>
                                <p>20 peserta aktif</p>
                                <div class="progress mt-1" style="width:120px;">
                                    <div class="progress-bar" style="width:20%;background:#7c3aed;"></div>
                                </div>
                            </div>
                            <div class="ms-auto">
                                <strong>20</strong>
                                <span>peserta</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- TABEL PESERTA -->
            <div class="col-lg-8">
                <div class="card-panel">
                    <div class="panel-head">
                        <h6>Peserta Terbaru</h6>
                        <a href="#"
                            style="font-size:12px;color:var(--brand-accent);text-decoration:none;font-weight:600;">Lihat
                            Semua →</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Program</th>
                                    <th>Batch</th>
                                    <th>Status</th>
                                    <th>Progres</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width:30px;height:30px;border-radius:50%;background:#1a3c5e;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">
                                                RH</div>
                                            <div>
                                                <div style="font-weight:600;font-size:13px;">Rina Hasibuan</div>
                                                <div style="font-size:11px;color:var(--brand-muted);">
                                                    rina@email.com
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>🏨 Perhotelan</td>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;">#B-47</span>
                                    </td>
                                    <td><span class="badge-status badge-aktif">Aktif</span></td>
                                    <td>
                                        <div style="font-size:11px;font-weight:600;margin-bottom:3px;">72%</div>
                                        <div class="progress" style="width:80px;">
                                            <div class="progress-bar" style="width:72%;background:#1a3c5e;"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width:30px;height:30px;border-radius:50%;background:#e8a020;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">
                                                AS</div>
                                            <div>
                                                <div style="font-weight:600;font-size:13px;">Ahmad Syahputra</div>
                                                <div style="font-size:11px;color:var(--brand-muted);">
                                                    ahmad@email.com</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>🍽️ Restoran</td>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;">#B-46</span>
                                    </td>
                                    <td><span class="badge-status badge-selesai">Selesai</span></td>
                                    <td>
                                        <div style="font-size:11px;font-weight:600;margin-bottom:3px;">100%</div>
                                        <div class="progress" style="width:80px;">
                                            <div class="progress-bar" style="width:100%;background:#16a34a;">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width:30px;height:30px;border-radius:50%;background:#16a34a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">
                                                DN</div>
                                            <div>
                                                <div style="font-weight:600;font-size:13px;">Dewi Nainggolan</div>
                                                <div style="font-size:11px;color:var(--brand-muted);">
                                                    dewi@email.com
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>🌐 Bhs. Inggris</td>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;">#B-47</span>
                                    </td>
                                    <td><span class="badge-status badge-aktif">Aktif</span></td>
                                    <td>
                                        <div style="font-size:11px;font-weight:600;margin-bottom:3px;">45%</div>
                                        <div class="progress" style="width:80px;">
                                            <div class="progress-bar" style="width:45%;background:#e8a020;"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width:30px;height:30px;border-radius:50%;background:#7c3aed;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">
                                                BP</div>
                                            <div>
                                                <div style="font-weight:600;font-size:13px;">Budi Pratama</div>
                                                <div style="font-size:11px;color:var(--brand-muted);">
                                                    budi@email.com
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>🍸 Bar</td>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;">#B-47</span>
                                    </td>
                                    <td><span class="badge-status badge-pending">Pending</span></td>
                                    <td>
                                        <div style="font-size:11px;font-weight:600;margin-bottom:3px;">10%</div>
                                        <div class="progress" style="width:80px;">
                                            <div class="progress-bar" style="width:10%;background:#7c3aed;"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width:30px;height:30px;border-radius:50%;background:#dc2626;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;">
                                                SF</div>
                                            <div>
                                                <div style="font-weight:600;font-size:13px;">Siti Fatimah</div>
                                                <div style="font-size:11px;color:var(--brand-muted);">
                                                    siti@email.com
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>🀄 Bhs. Mandarin</td>
                                    <td><span style="font-family:'DM Mono',monospace;font-size:12px;">#B-46</span>
                                    </td>
                                    <td><span class="badge-status badge-selesai">Selesai</span></td>
                                    <td>
                                        <div style="font-size:11px;font-weight:600;margin-bottom:3px;">100%</div>
                                        <div class="progress" style="width:80px;">
                                            <div class="progress-bar" style="width:100%;background:#16a34a;">
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN -->
            <div class="col-lg-4 d-flex flex-column gap-3">

                <!-- QUICK ACTIONS -->
                <div class="card-panel">
                    <div class="panel-head">
                        <h6>Aksi Cepat</h6>
                    </div>
                    <div class="p-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="#" class="quick-btn">
                                    <i class="bi bi-person-plus-fill"></i>
                                    <span>Tambah Peserta</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="quick-btn">
                                    <i class="bi bi-plus-circle-fill"></i>
                                    <span>Buka Program</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="quick-btn">
                                    <i class="bi bi-file-earmark-plus-fill"></i>
                                    <span>Buat Laporan</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="quick-btn">
                                    <i class="bi bi-send-fill"></i>
                                    <span>Kirim Sertifikat</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NOTIFIKASI -->
                <div class="card-panel flex-grow-1">
                    <div class="panel-head">
                        <h6>Notifikasi Terbaru</h6>
                        <span class="badge rounded-pill" style="background:#e8a020;color:#fff;font-size:10px;">3
                            baru</span>
                    </div>
                    <div class="px-4 pt-2 pb-2">
                        <div class="notif-item">
                            <div class="notif-dot" style="background:#e8f4ff;"><i class="bi bi-person-check-fill"
                                    style="color:#1a3c5e;font-size:14px;"></i></div>
                            <div>
                                <p>5 peserta baru mendaftar program Perhotelan</p>
                                <span>2 jam yang lalu</span>
                            </div>
                        </div>
                        <div class="notif-item">
                            <div class="notif-dot" style="background:#edfaf4;"><i class="bi bi-award-fill"
                                    style="color:#16a34a;font-size:14px;"></i></div>
                            <div>
                                <p>Batch #46 siap diwisuda — 32 peserta</p>
                                <span>Kemarin, 14:30</span>
                            </div>
                        </div>
                        <div class="notif-item">
                            <div class="notif-dot" style="background:#fff8e8;"><i class="bi bi-briefcase-fill"
                                    style="color:#e8a020;font-size:14px;"></i></div>
                            <div>
                                <p>JW Marriott mengirim 4 tawaran pekerjaan baru</p>
                                <span>10 Apr 2026</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- end row -->

    </div>
    <!-- end content -->
@endsection
