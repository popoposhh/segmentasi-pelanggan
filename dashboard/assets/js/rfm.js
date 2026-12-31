/**
 * assets/js/rfm.js
 * ------------------------------------------------------------------
 * Grafik distribusi 8 segmen RFM (dari window.__rfmData, dikirim oleh
 * pages/rfm.php) dan interaksi klik untuk memuat daftar customer
 * lewat api/rfm.php.
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1) Tombol Detail Customer dipasang PALING AWAL, supaya tetap jalan
    //    walau grafik gagal dirender (misal ApexCharts dari CDN tidak termuat).
    document.querySelectorAll('.js-detail-segmen').forEach(function (btn) {
        btn.addEventListener('click', function () {
            muatDetailCustomer(btn.getAttribute('data-segmen'), btn.getAttribute('data-kode'), btn.getAttribute('data-nama'));
        });
    });

    if (!window.__rfmData) {
        return;
    }

    // 2) Grafik
    if (typeof ApexCharts === 'undefined') {
        var el = document.querySelector('#chart-rfm-distribusi');
        if (el) {
            el.innerHTML = '<p class="section-note section-note--warning">Grafik gagal dimuat (library ApexCharts tidak termuat — cek koneksi internet). Gunakan tombol segmen di bagian Detail Customer.</p>';
        }
        return;
    }
    try {
        renderChartDistribusiSegmen(window.__rfmData);
    } catch (e) {
        console.error('Gagal render grafik:', e);
    }
});

function renderChartDistribusiSegmen(dataSegmen) {
    var kategori = dataSegmen.map(function (item) {
        return item.kode_pola + ' — ' + item.Segment_Name;
    });
    var jumlah = dataSegmen.map(function (item) {
        return parseInt(item.jumlah_customer, 10);
    });
    var warna = dataSegmen.map(function (item) {
        return item.M_Category === 'Atas' ? '#12876B' : '#C97A2B';
    });

    var options = {
        chart: {
            type: 'bar',
            height: 420,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
            animations: { easing: 'easeout', speed: 500 },
            events: {
                dataPointSelection: function (event, chartContext, config) {
                    var segmen = dataSegmen[config.dataPointIndex];
                    muatDetailCustomer(segmen.RFM_Segment_ID, segmen.kode_pola, segmen.Segment_Name);
                }
            }
        },
        series: [{ name: 'Jumlah Customer', data: jumlah }],
        xaxis: { categories: kategori, labels: { style: { fontSize: '11.5px' } } },
        plotOptions: {
            bar: { horizontal: true, borderRadius: 4, distributed: true, barHeight: '65%' }
        },
        colors: warna,
        legend: { show: false },
        dataLabels: {
            enabled: true,
            style: { fontSize: '11px', fontWeight: 600 },
            formatter: function (val) { return val.toLocaleString('id-ID'); }
        },
        grid: { borderColor: '#E3E7F0' },
        tooltip: {
            y: { formatter: function (val) { return val.toLocaleString('id-ID') + ' customer (klik untuk detail)'; } }
        }
    };

    var chart = new ApexCharts(document.querySelector('#chart-rfm-distribusi'), options);
    chart.render();
}

/**
 * Memanggil api/rfm.php untuk mengambil daftar customer pada segmen
 * yang diklik, lalu mengisi tabel di bagian #detail-customer.
 */
function muatDetailCustomer(segmentId, kodePola, namaSegmen) {
    var hint  = document.getElementById('rfm-detail-hint');
    var tbody = document.querySelector('#rfm-detail-table tbody');

    hint.textContent = 'Memuat customer segmen ' + kodePola + ' — ' + namaSegmen + ' ...';
    tbody.innerHTML = '';

    fetch('api/rfm.php?segment_id=' + encodeURIComponent(segmentId))
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json.status === 'error') {
                hint.textContent = 'Gagal memuat data: ' + json.message;
                return;
            }
            if (json.status === 'empty') {
                hint.textContent = 'Tidak ada customer pada segmen ' + kodePola + '.';
                return;
            }

            hint.textContent = 'Menampilkan ' + json.data.length + ' customer pertama pada segmen ' + kodePola + ' — ' + namaSegmen + ' (diurutkan dari Monetary tertinggi).';

            json.data.forEach(function (row) {
                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td>' + row.Customer_ID + '</td>' +
                    '<td>' + row.Country + '</td>' +
                    '<td>' + Number(row.Recency).toLocaleString('id-ID') + ' hari</td>' +
                    '<td>' + Number(row.Frequency).toLocaleString('id-ID') + '</td>' +
                    '<td>' + Number(row.Monetary).toLocaleString('id-ID', {minimumFractionDigits: 2}) + '</td>' +
                    '<td><code>' + row.RFM_Code + '</code></td>';
                tbody.appendChild(tr);
            });
        })
        .catch(function () {
            hint.textContent = 'Terjadi kesalahan koneksi saat memuat data.';
        });
}
