/**
 * assets/js/customer.js
 * ------------------------------------------------------------------
 * Logika Customer Explorer: mengirim pencarian & filter ke
 * api/customer.php lewat fetch(), menampilkan hasil sebagai
 * profile card, dan menangani 4 kondisi: ditemukan, tidak
 * ditemukan, input kosong, dan error koneksi.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    var inputId      = document.getElementById('cx-customer-id');
    var selectCountry= document.getElementById('cx-filter-country');
    var selectSegment= document.getElementById('cx-filter-segment');
    var selectCluster= document.getElementById('cx-filter-cluster');
    var btnSearch    = document.getElementById('cx-search-btn');
    var btnReset     = document.getElementById('cx-reset-btn');
    var status       = document.getElementById('cx-status');
    var results      = document.getElementById('cx-results');

    btnSearch.addEventListener('click', jalankanPencarian);
    inputId.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { jalankanPencarian(); }
    });
    btnReset.addEventListener('click', function () {
        inputId.value = '';
        selectCountry.value = '';
        selectSegment.value = '';
        selectCluster.value = '';
        results.innerHTML = '';
        status.textContent = 'Masukkan Customer ID atau pilih filter, lalu klik Cari. Hasil menampilkan maksimal 50 customer.';
        status.className = 'section-note';
    });

    function jalankanPencarian() {
        var customerId = inputId.value.trim();

        // Validasi input kosong SEKALIGUS semua filter kosong
        if (!customerId && !selectCountry.value && !selectSegment.value && !selectCluster.value) {
            status.textContent = 'Masukkan Customer ID atau pilih minimal satu filter terlebih dahulu.';
            status.className = 'section-note section-note--warning';
            results.innerHTML = '';
            return;
        }

        var params = new URLSearchParams();
        if (customerId) params.set('customer_id', customerId);
        if (selectCountry.value) params.set('country', selectCountry.value);
        if (selectSegment.value) params.set('rfm_segment_id', selectSegment.value);
        if (selectCluster.value) params.set('kmeans_cluster', selectCluster.value);

        status.textContent = 'Mencari...';
        status.className = 'section-note';
        results.innerHTML = '';

        fetch('api/customer.php?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (json) {
                if (json.status === 'error') {
                    status.textContent = 'Terjadi kesalahan: ' + json.message;
                    status.className = 'section-note section-note--warning';
                    return;
                }
                if (json.status === 'empty') {
                    status.textContent = 'Customer tidak ditemukan untuk pencarian ini.';
                    status.className = 'section-note section-note--warning';
                    return;
                }

                status.textContent = 'Ditemukan ' + json.data.length + ' customer.';
                status.className = 'section-note';
                json.data.forEach(function (c) { results.appendChild(buatProfileCard(c)); });
            })
            .catch(function () {
                status.textContent = 'Terjadi kesalahan koneksi ke server. Pastikan Apache dan MySQL berjalan.';
                status.className = 'section-note section-note--warning';
            });
    }

    function buatProfileCard(c) {
        var card = document.createElement('div');
        card.className = 'customer-card';
        card.innerHTML =
            '<div class="customer-card__head">' +
                '<span class="customer-card__id">#' + c.Customer_ID + '</span>' +
                '<span class="customer-card__country">' + c.Country + '</span>' +
            '</div>' +
            '<div class="customer-card__rfm">' +
                rfmMini('R', c.Recency, 'hari', 'var(--dim-recency)') +
                rfmMini('F', c.Frequency, 'transaksi', 'var(--dim-frequency)') +
                rfmMini('M', Number(c.Monetary).toLocaleString('id-ID', {minimumFractionDigits: 2}), '', 'var(--dim-monetary)') +
            '</div>' +
            '<div class="customer-card__scores">' +
                'R_Score ' + c.R_Score + ' · F_Score ' + c.F_Score + ' · M_Score ' + c.M_Score +
                ' · RFM Code <code>' + c.RFM_Code + '</code>' +
            '</div>' +
            '<div class="customer-card__segments">' +
                '<span class="badge badge--rfm">' + c.RFM_Segment + '</span>' +
                '<span class="badge badge--kmeans">Cluster ' + c.KMeans_Cluster + ' — ' + c.KMeans_Segment + '</span>' +
            '</div>';
        return card;
    }

    function rfmMini(label, value, unit, color) {
        return '<div class="rfm-mini" style="--mini-color:' + color + '">' +
                    '<span class="rfm-mini__label">' + label + '</span>' +
                    '<span class="rfm-mini__value">' + value + (unit ? ' ' + unit : '') + '</span>' +
               '</div>';
    }
});
