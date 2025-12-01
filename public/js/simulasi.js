// Helper ambil angka
function num(id) {
    let val = document.getElementById(id).value;
    if (!val) return 0;
    val = val.replace(/[^0-9]/g, "");
    return parseFloat(val) || 0;
}

document.getElementById("hitungKPR").addEventListener("click", function () {

    const hargaRumah = parseFloat(document.getElementById("TipeRumah").value) || 0;
    const margin = parseFloat(document.getElementById("margin").value) / 100 || 0;
    const penghasilan = num("TotalBulanan");
    const uangMuka = num("UangMuka");
    const jangkaWaktu = parseFloat(document.getElementById("JangkaWaktu").value) || 0;
    const cicilanLain = num("CicilanLain");

    const pinjaman = hargaRumah - uangMuka;
    const totalPinjaman = pinjaman + (pinjaman * margin * jangkaWaktu);
    const cicilanPerBulan = Math.round(totalPinjaman / jangkaWaktu / 12);
    const cicilanDitambah = cicilanPerBulan + cicilanLain;
    const persentaseCicilan = Math.round((cicilanDitambah / penghasilan) * 100);

    if(persentaseCicilan < 40){
        document.getElementById("persentaseCicilan").classList.add("text-success");
        document.getElementById("persentaseCicilan").classList.remove("text-danger");
    }else{
        document.getElementById("persentaseCicilan").classList.add("text-danger");
        document.getElementById("persentaseCicilan").classList.remove("text-success");
    }

    const formatRupiah = (angka) =>
        "Rp " + angka.toLocaleString("id-ID", { maximumFractionDigits: 0 });

    // Output ringkas
    document.querySelector("#Pinjaman + h4").textContent = formatRupiah(pinjaman);
    document.querySelector("#TotalPinjaman + h4").textContent = formatRupiah(totalPinjaman);
    document.querySelector("#CicilanPerBulan + h4").textContent = formatRupiah(cicilanPerBulan);
    document.querySelector("#PersentaseCicilan + h4").textContent = persentaseCicilan + "%";

    // Tampilkan detail
    document.getElementById("detailSimulasi").style.display = "block";

    // ✅ Update elemen yang single
    document.getElementById("hargaRumah").textContent = hargaRumah.toLocaleString("id-ID");
    document.getElementById("uangMuka").textContent = uangMuka.toLocaleString("id-ID");
    document.getElementById("marginDetail").textContent = (margin * 100).toFixed(2);
    document.getElementById("penghasilanBulanan").textContent = penghasilan.toLocaleString("id-ID");
    document.getElementById("persentaseCicilan").textContent = persentaseCicilan + "%";

    // ✅ Update elemen yang banyak (pakai class)
    document.querySelectorAll(".pinjaman").forEach(el => el.textContent = pinjaman.toLocaleString("id-ID"));
    document.querySelectorAll(".tenor").forEach(el => el.textContent = jangkaWaktu);
    document.querySelectorAll(".totalPinjaman").forEach(el => el.textContent = Math.round(totalPinjaman).toLocaleString("id-ID"));
    document.querySelectorAll(".cicilanPerBulan").forEach(el => el.textContent = Math.round(cicilanPerBulan).toLocaleString("id-ID"));
});


// Format angka ke Rp
function formatRupiah(angka) {
    return "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Hapus Rp dan . untuk ambil angka murni
function cleanNumber(angka) {
    return angka.replace(/[Rp.\s]/g, "") || "0";
}

// Event format saat mengetik
document.querySelectorAll(".rupiah-input").forEach(input => {
    input.addEventListener("input", function () {
        let raw = this.value.replace(/[^0-9]/g, "");
        this.value = raw === "" ? "" : "Rp " + raw.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });

    input.addEventListener("focus", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    input.addEventListener("blur", function () {
        let raw = this.value.replace(/[^0-9]/g, "");
        this.value = raw === "" ? "" : "Rp " + raw.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
});
