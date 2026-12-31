/**
 * assets/js/app.js
 * ------------------------------------------------------------------
 * Logika global yang dipakai di SEMUA halaman:
 *   1. Buka/tutup grup menu sidebar (accordion)
 *   2. Animasi count-up pada angka KPI (elemen [data-countup])
 *
 * Logika khusus satu halaman (misal render chart Overview) ada di
 * file JS terpisah (overview.js, dst), bukan di sini.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    initSidebarAccordion();
    initCountUp();
});

/**
 * Membuat setiap grup menu sidebar (RFM, K-Means, Comparison) bisa
 * dibuka/ditutup dengan klik pada tombolnya.
 */
function initSidebarAccordion() {
    var groupToggles = document.querySelectorAll('.sidebar__group-toggle');

    groupToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var group = toggle.closest('.sidebar__group');
            group.classList.toggle('is-open');
        });
    });
}

/**
 * Menganimasikan angka pada elemen [data-countup] dari 0 menuju
 * nilai aslinya, memberi kesan "hidup" tanpa mengubah data.
 */
function initCountUp() {
    var elements = document.querySelectorAll('[data-countup]');

    elements.forEach(function (el) {
        var target = parseFloat(el.getAttribute('data-countup'));
        if (isNaN(target)) {
            return;
        }

        var duration = 900; // milidetik
        var startTime = null;

        function step(timestamp) {
            if (!startTime) {
                startTime = timestamp;
            }
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var current = Math.floor(progress * target);
            el.textContent = current.toLocaleString('id-ID');

            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('id-ID');
            }
        }

        window.requestAnimationFrame(step);
    });
}
