function tampilkanTanggal() {
    let tanggal = new Date();
    document.getElementById("tanggal").innerHTML =
        "Hari ini: " + tanggal.toLocaleDateString();
}

function pesan() {
    alert("Selamat datang di biodata ainii!");
}

window.onload = function() {
    tampilkanTanggal();
}
