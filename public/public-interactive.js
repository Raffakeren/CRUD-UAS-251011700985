document.addEventListener("DOMContentLoaded", function () {
    if (window.location.pathname.startsWith("/admin") || window.location.pathname.startsWith("/login")) return;

    const allCards = Array.from(document.querySelectorAll(".card")).filter(c => {
        if (c.querySelector("form") || c.querySelector("input") || c.querySelector("select")) return false;
        return /KA-\d+/i.test(c.textContent);
    });

    if (allCards.length === 0) return;

    // Bungkus kartu jadwal menjadi grid horizontal 2 kolom menyamping
    const parent = allCards[0].parentElement;
    const gridWrapper = document.createElement("div");
    gridWrapper.className = "jadwal-horizontal-grid";
    parent.insertBefore(gridWrapper, allCards[0]);
    allCards.forEach(card => {
        if (card.parentElement !== gridWrapper) {
            gridWrapper.appendChild(card);
        }
    });

    const modalHtml = `
    <div class="modal fade" id="detailJadwalModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background-color:#36415A; color:#E0F8C7; border:1px solid #B7D894; border-radius:16px;">
          <div class="modal-header" style="border-bottom:1px solid rgba(183,216,148,0.25);">
            <h5 class="modal-title fw-bold" style="color:#B7D894;" id="modalKodeJudul">Detail Jadwal KRL</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <div class="row g-4 align-items-center">
              <div class="col-md-5 text-center">
                <img id="modalFotoKereta" src="" alt="Foto KRL" class="img-fluid rounded-3 shadow" style="max-height:210px; width:100%; object-fit:cover; border:2px solid #B7D894;">
              </div>
              <div class="col-md-7">
                <span id="modalStatus" class="badge mb-2" style="background-color:#B7D894; color:#202734; font-size:0.85rem;"></span>
                <h4 id="modalNamaKereta" class="fw-bold mb-1" style="color:#E0F8C7;"></h4>
                <p id="modalRute" class="mb-3" style="color:#B7D894; font-size:1.05rem;"></p>
                <div class="row g-2 p-3 rounded-3" style="background-color:#202734;">
                  <div class="col-6">
                    <small class="text-uppercase opacity-75 d-block">Keberangkatan</small>
                    <strong id="modalBerangkat" class="fs-5" style="color:#B7D894;"></strong>
                  </div>
                  <div class="col-6">
                    <small class="text-uppercase opacity-75 d-block">Kedatangan & Estimasi</small>
                    <strong id="modalTiba" class="fs-5" style="color:#E0F8C7;"></strong>
                  </div>
                  <div class="col-6 mt-3">
                    <small class="text-uppercase opacity-75 d-block">Tarif Tap-In (KMT/QRIS)</small>
                    <strong id="modalTarif" style="color:#E0F8C7;"></strong>
                  </div>
                  <div class="col-6 mt-3">
                    <small class="text-uppercase opacity-75 d-block">Jalur / Peron</small>
                    <strong id="modalPeron" style="color:#B7D894;"></strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="border-top:1px solid rgba(183,216,148,0.25);">
            <small class="me-auto opacity-75">Cukup tap-in KMT / Kartu Uang Elektronik / QRIS di gate stasiun.</small>
            <button type="button" class="btn fw-semibold" style="background-color:#B7D894; color:#202734;" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>`;
    document.body.insertAdjacentHTML("beforeend", modalHtml);

    const modalEl = new bootstrap.Modal(document.getElementById("detailJadwalModal"));

    allCards.forEach(card => {
        card.classList.add("jadwal-card-clickable");
        card.title = "Klik untuk melihat detail jadwal kereta";
        card.addEventListener("click", function (e) {
            if (e.target.closest("form, input, button, a")) return;

            const img = card.querySelector("img");
            const textLines = card.innerText.split("\n").map(t => t.trim()).filter(Boolean);

            document.getElementById("modalFotoKereta").src = img ? img.src : "";
            const kodeLine = textLines.find(t => /^KA-\d+/i.test(t)) || "Jadwal KRL";
            const namaLine = textLines.find(t => t.includes("Commuter Line")) || textLines[1] || "KRL Commuter Line";
            const ruteLine = textLines.find(t => t.includes("→") || t.includes("Stasiun")) || "";
            const statusLine = textLines.find(t => ["Tepat Waktu", "Persiapan Berangkat", "Terlambat"].includes(t)) || "Tepat Waktu";
            const jamMatches = card.innerText.match(/\d{2}:\d{2}/g) || ["--:--", "--:--"];
            const tarifMatch = card.innerText.match(/Rp\s?[\d\.]+/i);
            const peronMatch = card.innerText.match(/Peron\s?\d+/i);

            document.getElementById("modalKodeJudul").textContent = "Detail Perjalanan • " + kodeLine;
            document.getElementById("modalNamaKereta").textContent = namaLine;
            document.getElementById("modalRute").textContent = ruteLine;
            document.getElementById("modalStatus").textContent = statusLine;
            document.getElementById("modalBerangkat").textContent = jamMatches[0] + " WIB";
            document.getElementById("modalTiba").textContent = (jamMatches[1] || "--:--") + " WIB";
            document.getElementById("modalTarif").textContent = tarifMatch ? tarifMatch[0] : "Rp 3.000";
            document.getElementById("modalPeron").textContent = peronMatch ? peronMatch[0] : "Peron 1";

            modalEl.show();
        });
    });
});
// Tambah Menu Navbar: Panduan & Tarif + Tentang Kami
document.addEventListener("DOMContentLoaded", function () {
    if (window.location.pathname.startsWith("/admin") || window.location.pathname.startsWith("/login")) return;

    const navList = document.querySelector(".navbar-nav");
    if (navList && !document.getElementById("navPanduanLink")) {
        const extraNav = `
            <li class="nav-item">
                <a class="nav-link fw-semibold" id="navPanduanLink" href="#" data-bs-toggle="modal" data-bs-target="#panduanKrlModal" style="color: #E0F8C7;">Panduan & Tarif</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-semibold" id="navTentangLink" href="#" data-bs-toggle="modal" data-bs-target="#tentangKamiModal" style="color: #E0F8C7;">Tentang Kami</a>
            </li>
        `;
        navList.insertAdjacentHTML("beforeend", extraNav);
    }

    const extraModals = `
    <!-- Modal Panduan & Tarif KRL -->
    <div class="modal fade" id="panduanKrlModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background-color:#36415A; color:#E0F8C7; border:1px solid #B7D894; border-radius:16px;">
          <div class="modal-header" style="border-bottom:1px solid rgba(183,216,148,0.25);">
            <h5 class="modal-title fw-bold" style="color:#B7D894;">Panduan Naik & Tarif KRL Commuter Line</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <div class="p-3 rounded-3 mb-3" style="background-color:#202734;">
              <h6 class="fw-bold mb-2" style="color:#B7D894;">1. Sistem Pembayaran (Tanpa Booking Kursi)</h6>
              <p class="mb-0 small">KRL Commuter Line tidak memakai sistem pemesanan kursi. Penumpang cukup melakukan <strong>Tap-In</strong> di gate masuk dan <strong>Tap-Out</strong> di gate keluar menggunakan <strong>KMT (Kartu Multi Trip)</strong>, kartu uang elektronik bank (e-Money, Flazz, Brizzi, TapCash), atau <strong>QRIS</strong>.</p>
            </div>
            <div class="p-3 rounded-3 mb-3" style="background-color:#202734;">
              <h6 class="fw-bold mb-2" style="color:#B7D894;">2. Ketentuan Tarif Progresif</h6>
              <ul class="mb-0 small ps-3">
                <li><strong>25 km pertama:</strong> Rp 3.000</li>
                <li><strong>Setiap 10 km berikutnya:</strong> + Rp 1.000 (berlaku pembulatan ke atas)</li>
                <li>Pastikan saldo kartu minimal mencukupi tarif terjauh sebelum melakukan Tap-In.</li>
              </ul>
            </div>
            <div class="p-3 rounded-3" style="background-color:#202734;">
              <h6 class="fw-bold mb-2" style="color:#B7D894;">3. Cakupan 6 Lintas Commuter Line Jabodetabek</h6>
              <div class="d-flex flex-wrap gap-2 mt-2">
                <span class="badge" style="background-color:#E11D48;">Lin Bogor (Merah)</span>
                <span class="badge" style="background-color:#2563EB;">Lin Cikarang (Biru)</span>
                <span class="badge" style="background-color:#16A34A;">Lin Rangkasbitung (Hijau)</span>
                <span class="badge" style="background-color:#9333EA;">Lin Tangerang (Cokelat)</span>
                <span class="badge" style="background-color:#EA580C;">Lin Tanjung Priok (Pink)</span>
                <span class="badge" style="background-color:#0D9488;">Lin Nambo</span>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="border-top:1px solid rgba(183,216,148,0.25);">
            <button type="button" class="btn fw-semibold" style="background-color:#B7D894; color:#202734;" data-bs-dismiss="modal">Mengerti</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Tentang Kami -->
    <div class="modal fade" id="tentangKamiModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#36415A; color:#E0F8C7; border:1px solid #B7D894; border-radius:16px;">
          <div class="modal-header" style="border-bottom:1px solid rgba(183,216,148,0.25);">
            <h5 class="modal-title fw-bold" style="color:#B7D894;">Tentang KRL Info Board</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <p class="small mb-3"><strong>KRL Info Board</strong> adalah sistem informasi jadwal keberangkatan KRL Commuter Line Jabodetabek berbasis web yang dirancang untuk memudahkan penumpang mengecek jadwal perjalanan 24 jam, tarif, peron, dan status keberangkatan kereta secara cepat dan akurat.</p>
            <div class="p-3 rounded-3" style="background-color:#202734; border-left: 4px solid #B7D894;">
              <small class="text-uppercase opacity-75 d-block mb-1">Informasi Pengembang (UAS Rekayasa Web)</small>
              <div class="fw-bold fs-6" style="color:#B7D894;">Raffa Fauzan Akbar</div>
              <div class="small">NIM: <strong>251011700985</strong> • Kelas: <strong>03SIFM03</strong></div>
              <div class="small opacity-75 mt-1">Universitas Pamulang • Semester Ganjil 2026/2027</div>
            </div>
          </div>
          <div class="modal-footer" style="border-top:1px solid rgba(183,216,148,0.25);">
            <button type="button" class="btn fw-semibold" style="background-color:#B7D894; color:#202734;" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>`;

    document.body.insertAdjacentHTML("beforeend", extraModals);
});
// Sinkronisasi dinamis Panduan/Tentang Kami dari Database + Tombol Pengaturan di Admin
document.addEventListener("DOMContentLoaded", function () {
    if (window.location.pathname.startsWith("/admin/jadwals")) {
        const exportBtn = document.querySelector("a[href*='export-pdf']");
        const createBtn = document.querySelector("a[href*='create']");
        const actionContainer = (exportBtn && exportBtn.parentElement) || (createBtn && createBtn.parentElement);
        if (actionContainer && !document.getElementById("btnAdminSettings")) {
            const btn = document.createElement("a");
            btn.id = "btnAdminSettings";
            btn.href = "/admin/settings";
            btn.className = "btn btn-outline-light fw-semibold ms-2";
            btn.textContent = "⚙ Pengaturan Info & Tarif";
actionContainer.appendChild(btn);
}
}
if (!window.location.pathname.startsWith("/admin") && !window.location.pathname.startsWith("/login")) {
fetch("/api/site-settings")
.then(function(res) { return res.json(); })
.then(function(data) {
if (!data || Object.keys(data).length === 0) return;
const pModal = document.querySelector("#panduanKrlModal .modal-body");
if (pModal && data.panduan_pembayaran && data.panduan_tarif) {
const boxes = pModal.querySelectorAll("div.p-3");
if (boxes[0]) boxes[0].querySelector("p").textContent = data.panduan_pembayaran;
if (boxes[1]) {
const ul = boxes[1].querySelector("ul");
const lines = data.panduan_tarif.split("\n").filter(Boolean);
ul.innerHTML = lines.map(function(line) { return "" + line + ""; }).join("");
}
}
const tModal = document.querySelector("#tentangKamiModal .modal-body");
if (tModal && data.tentang_deskripsi) {
const desc = tModal.querySelector("p");
if (desc) desc.textContent = data.tentang_deskripsi;
const infoBox = tModal.querySelector("div.p-3");
if (infoBox) {
const divs = infoBox.querySelectorAll("div");
if (divs[0] && data.tentang_pengembang) divs[0].textContent = data.tentang_pengembang;
if (divs[1] && data.tentang_kampus) divs[1].textContent = data.tentang_kampus;
}
}
})
.catch(function() {});
}
});