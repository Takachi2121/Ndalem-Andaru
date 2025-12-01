<link rel="stylesheet" href="{{ asset('css/simulation.css') }}">

<div id="overlay"></div>

<div id="popup" class="bg-dark">
    <div class="row d-flex justify-content-between align-items-center px-3">
        <h5 class="py-3 ps-0 my-0 text-white fw-semibold">Simulasi KPR 🏠</h5>
        <i class="fa-solid fa-xmark pe-0 text-white" id="closePopup"></i>
    </div>
    <div class="row bg-dark">
        <div class="col-md-6 col-sm-12">
            <div class="form-group mb-2">
                <label for="TipeRumah" class="text-white mb-2">Tipe Rumah</label>
                <select name="Tipe" id="TipeRumah" class="form-control">
                    <option value="" class="d-none" disabled selected>Pilih Tipe Rumah</option>
                    <option value="3428910107">Tipe A1 - Lotus (Rp. 3.428.910.107)</option>
                    <option value="3396875867">Tipe A4 - Lotus (Rp. 3.396.875.867)</option>
                    <option value="3731412445">Tipe B4 - Orchid (Rp. 3.731.412.445)</option>
                    <option value="3205112268">Tipe H1 - Sakura (Rp. 3.205.112.268)</option>
                    <option value="3244352469">Tipe H2 - Sakura (Rp. 3.244.352.469)</option>
                </select>
            </div>
            <div class="form-group mb-2">
                <label for="margin" class="text-white mb-2">Margin (setara ±7.00 - 9.50% p.a)</label>
                <input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'');" placeholder="contoh: 8" id="margin" class="form-control">
            </div>
            <div class="form-group mb-2">
                <label for="TotalBulanan" class="text-white mb-2">Penghasilan bulanan keluarga</label>
                <input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'');" placeholder="contoh: 10000000" id="TotalBulanan" class="form-control rupiah-input">
            </div>
            <div class="form-group mb-2">
                <label for="UangMuka" class="text-white mb-2">Uang Muka (min. 20% dari harga rumah)</label>
                <input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'');" placeholder="contoh: 43680000" id="UangMuka" class="form-control rupiah-input">
            </div>
            <div class="form-group mb-2">
                <label for="JangkaWaktu" class="text-white mb-2">Jangka Waktu (dalam tahun)</label>
                <select id="JangkaWaktu" class="form-control">
                    <option value="" class="d-none" disabled selected>Pilih Jangka Waktu</option>
                    <option value="5">5 Tahun</option>
                    <option value="10">10 Tahun</option>
                    <option value="15">15 Tahun</option>
                    <option value="20">20 Tahun</option>
                    <option value="25">25 Tahun</option>
                </select>
            </div>
            <div class="form-group mb-2">
                <label for="CicilanLain" class="text-white mb-2">Cicilan Lain perbulan (mis. mobil, opsional)</label>
                <input type="text" oninput="this.value=this.value.replace(/[^0-9.]/g,'');" placeholder="contoh: 100000" id="CicilanLain" class="form-control rupiah-input">
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <h5 class="text-white text-start">Hasil Perhitungan Simulasi</h5>
            <div id="hasilSimulasi" class="text-white">
                <p class="text-white mb-0" id="Pinjaman">Pinjaman</p>
                <h4>Rp 0</h4>
                <p class="text-white mb-0" id="TotalPinjaman">Total Pinjaman</p>
                <h4>Rp 0</h4>
                <p class="text-white mb-0" id="CicilanPerBulan">Cicilan / Bulan</p>
                <h4>Rp 0</h4>
                <p class="text-white mb-0" id="PersentaseCicilan">Persentase Cicilan</p>
                <h4>Rp 0</h4>
                <p class="text-white-50 mb-0 text-start">* Pengajuan KPR Kemungkinan besar diterima bila persentase cicilan kurang dari 40% <strong>(Referensi KPR BTN)</strong></p>
            </div>
        </div>
        <div class="col-12 text-center mb-3">
            <button id="hitungKPR" class="cta-btn2"><i class="fa-solid fa-calculator me-2"></i>Hitung KPR</button>
        </div>
        <div id="detailSimulasi" style="display: none;">
            <h5 class="text-white w-100">Perhitungan Lengkap Simulasi KPR</h5>
            <div class="col-md-12 d-flex gap-4 flex-wrap mb-4">
                <div class="rumusSimulasi">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Pinjaman</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Harga Rumah - Uang Muka</p>
                            <p class="text-white text-start mb-1">Rp <span id="hargaRumah">0</span> - Rp <span id="uangMuka">0</span></p>
                            <p class="text-white text-start mb-1">Rp <span class="pinjaman">0</span></p>
                        </div>
                    </div>
                </div>
                <div class="rumusSimulasi">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Total Pinjaman</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Pinjaman + (Pinjaman x Margin x Tenor)</p>
                            <p class="text-white text-start mb-1">Rp <span class="pinjaman">0</span> + (Rp <span class="pinjaman">0</span> x <span id="marginDetail">0</span> x <span class="tenor">0</span>)</p>
                            <p class="text-white text-start mb-1">Rp <span class="totalPinjaman">0</span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 d-flex gap-4 flex-wrap mb-3">
                <div class="rumusSimulasi">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Cicilan per Bulan</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Total Pinjaman / Tenor / 12 bulan</p>
                            <p class="text-white text-start mb-1">Rp <span class="totalPinjaman">0</span> / <span class="tenor">0</span> / 12</p>
                            <p class="text-white text-start mb-1">Rp <span class="cicilanPerBulan">0</span></p>
                        </div>
                    </div>
                </div>
                <div class="rumusSimulasi">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Persentase Cicilan</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-white text-start mb-1">Cicilan Bulanan / Penghasilan Bulanan</p>
                            <p class="text-white text-start mb-1">Rp <span class="cicilanPerBulan">0</span> / Rp <span id="penghasilanBulanan">0</span></p>
                            <p class="text-white text-start mb-1"><span id="persentaseCicilan">0</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/simulasi.js') }}"></script>

