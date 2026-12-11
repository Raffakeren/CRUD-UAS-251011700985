(function () {
    const krlPhotos = ["/images/jadwals/krl-1.jpg", "/images/jadwals/krl-2.jpg", "/images/jadwals/krl-3.jpg", "/images/jadwals/krl-4.jpg", "/images/jadwals/krl-5.jpg", "/images/jadwals/krl-6.jpg"];
    if (krlPhotos.length === 0) return;
    function replaceBrokenImages() {
        document.querySelectorAll("img").forEach((img, i) => {
            if (img.src.includes("/storage/") || (img.complete && img.naturalWidth === 0)) {
                img.src = krlPhotos[i % krlPhotos.length];
            }
            img.onerror = function () {
                this.onerror = null;
                this.src = krlPhotos[i % krlPhotos.length];
            };
        });
    }
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", replaceBrokenImages);
    } else {
        replaceBrokenImages();
    }
})();
