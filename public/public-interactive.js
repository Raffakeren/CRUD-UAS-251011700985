document.addEventListener("DOMContentLoaded", function () {
    if (window.location.pathname.startsWith("/admin") || window.location.pathname.startsWith("/login")) return;

    // Hanya ambil kartu jadwal asli (yang mengandung kode perjalanan "KA-" dan TIDAK punya input/form)
    const allCards = Array.from(document.querySelectorAll(".card")).filter(c => {
        if (c.querySelector("form") || c.querySelector("input") || c.querySelector("select")) return false;
        return /KA-\d+/i.test(c.textContent);
    });

    if (allCards.length === 0) return;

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

// Auto-fix gambar broken di cloud server (Wasmer)
document.addEventListener("DOMContentLoaded", function () {
    const krlFallbackImages = [
        "/images/jadwals/krl-bogor.png",
        "/images/jadwals/krl-rangkas.png",
        "/images/jadwals/krl-cikarang.png",
        "/images/jadwals/krl-tangerang.png",
        "/images/jadwals/krl-tanjungpriok.png",
        "/images/jadwals/krl-nambo.png"
    ];
    document.querySelectorAll("img").forEach((img, index) => {
        const fixImg = () => {
            if (!img.dataset.fixed) {
                img.dataset.fixed = "true";
                img.src = krlFallbackImages[index % krlFallbackImages.length];
            }
        };
        img.addEventListener("error", fixImg);
        if (img.complete && img.naturalWidth === 0) fixImg();
    });
});
