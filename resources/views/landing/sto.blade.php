<style>
<style>
    .struktur-organisasi {
        background: #f8f9fa;
    }

    .org-chart {
        text-align: center;
    }

    .org-level {
        margin-bottom: 25px;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
        align-items: start;
    }

    .org-group {
        background: #ffffff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .sub-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 15px;
    }

    .org-card {
        background: #ffffff;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 12px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.05);
    }

    .org-card h5,
    .org-card h6 {
        margin-bottom: 5px;
        font-weight: 700;
    }

    .org-card p {
        margin: 0;
        font-size: 14px;
        color: #666;
    }

    .org-card span {
        font-weight: 600;
        color: #333;
    }

    .kepala {
        background: #0d6efd;
        color: white;
        min-width: 260px;
    }

    .kepala p {
        color: #e9ecef;
    }

    .komite {
        background: #ffc107;
        color: #222;
        min-width: 240px;
    }

    .title {
        background: #198754;
        color: white;
    }

    .sub-title {
        background: #6f42c1;
        color: white;
    }

    .peserta {
        background: #dc3545;
        color: white;
        min-width: 250px;
    }

    @media (max-width: 768px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }

        .sub-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
</style>   
<section class="struktur-organisasi py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Struktur Organisasi</h2>
            <p class="text-muted">UPT SDN Lembang Bau No. 16 Kepulauan Selayar</p>
        </div>

        <div class="org-chart">

            <!-- Kepala Sekolah -->
            <div class="org-level">
                <div class="org-card kepala">
                    <h5>Kepala Sekolah</h5>
                    <p>Nurjannah L, S.Pd</p>
                </div>
            </div>

            <!-- Komite Sekolah -->
            <div class="org-level">
                <div class="org-card komite">
                    <h5>Komite Sekolah</h5>
                    <p>Zukkifli</p>
                </div>
            </div>

            <!-- Bagian Utama -->
            <div class="org-level grid-2">

                <!-- Pendidik -->
                <div class="org-group">
                    <div class="org-card title">
                        <h5>Pendidik</h5>
                    </div>

                    <div class="sub-grid">

                        <div class="org-subgroup">
                            <div class="org-card sub-title">
                                <h6>Guru Kelas</h6>
                            </div>
                            <div class="org-card"><span>Guru Kelas I</span></div>
                            <div class="org-card"><span>Guru Kelas II</span></div>
                            <div class="org-card"><span>Guru Kelas III</span></div>
                            <div class="org-card"><span>Guru Kelas IV</span></div>
                            <div class="org-card"><span>Guru Kelas V</span></div>
                            <div class="org-card"><span>Guru Kelas VI</span></div>
                        </div>

                        <div class="org-subgroup">
                            <div class="org-card sub-title">
                                <h6>Guru Mata Pelajaran</h6>
                            </div>
                            <div class="org-card"><span>Guru Pendais</span></div>
                            <div class="org-card"><span>Guru PJOK</span></div>
                            <div class="org-card"><span>Guru SBK</span></div>
                        </div>

                        <div class="org-subgroup">
                            <div class="org-card sub-title">
                                <h6>Pendidik Lainnya</h6>
                            </div>
                            <div class="org-card"><span>Guru Kontrak</span></div>
                            <div class="org-card"><span>Guru Kontrak</span></div>
                            <div class="org-card"><span>Guru Kontrak</span></div>
                            <div class="org-card"><span>Guru Kontrak</span></div>
                        </div>

                    </div>
                </div>

                <!-- Tenaga Kependidikan -->
                <div class="org-group">
                    <div class="org-card title">
                        <h5>Tenaga Kependidikan</h5>
                    </div>

                    <div class="org-card"><span>Operator</span></div>
                    <div class="org-card"><span>Pustakawan</span></div>
                    <div class="org-card"><span>Administrasi</span></div>
                </div>

            </div>

            <!-- Penjaga Sekolah -->
            <div class="org-level">
                <div class="org-card">
                    <h5>Penjaga Sekolah</h5>
                    <p>Nama Penjaga Sekolah</p>
                </div>
            </div>

            <!-- Peserta Didik -->
            <div class="org-level">
                <div class="org-card peserta">
                    <h5>Peserta Didik</h5>
                </div>
            </div>

        </div>
    </div>
</section>