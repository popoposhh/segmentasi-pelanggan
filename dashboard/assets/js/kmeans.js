/**
 * assets/js/kmeans.js
 * ------------------------------------------------------------------
 * Grafik Elbow, Silhouette, dan distribusi cluster K-Means, memakai
 * data dari window.__kmeansData (dikirim oleh pages/kmeans.php).
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1) Tombol Detail Customer dipasang PALING AWAL, supaya tetap jalan
    //    walau grafik gagal dirender (misal ApexCharts dari CDN tidak termuat).
    document.querySelectorAll('.js-detail-cluster').forEach(function (btn) {
        btn.addEventListener('click', function () {
            muatDetailCluster(btn.getAttribute('data-cluster'), btn.getAttribute('data-nama'));
        });
    });

    if (!window.__kmeansData) {
        return;
    }

    // 2) Grafik: tiap grafik dibungkus try/catch agar satu error tidak mematikan yang lain.
    if (typeof ApexCharts === 'undefined') {
        ['#chart-elbow', '#chart-silhouette', '#chart-kmeans-distribusi'].forEach(function (sel) {
            var el = document.querySelector(sel);
            if (el) {
                el.innerHTML = '<p class="section-note section-note--warning">Grafik gagal dimuat (library ApexCharts tidak termuat — cek koneksi internet). Gunakan tombol cluster di bagian Detail Customer.</p>';
            }
        });
        return;
    }
    [
        function () { renderChartElbow(window.__kmeansData.evaluasi); },
        function () { renderChartSilhouette(window.__kmeansData.evaluasi, window.__kmeansData.kTerpilih); },
        function () { renderChartDistribusiCluster(window.__kmeansData.distribusi); }
    ].forEach(function (jalankan) {
        try { jalankan(); } catch (e) { console.error('Gagal render grafik:', e); }
    });
});

function renderChartElbow(evaluasi) {
    var kValues = Object.keys(evaluasi);
    var inertia = kValues.map(function (k) { return evaluasi[k].inertia; });

    var options = {
        chart: { type: 'line', height: 300, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Inertia', data: inertia }],
        xaxis: { categories: kValues.map(function (k) { return 'K=' + k; }) },
        colors: ['#2F5FE0'],
        stroke: { curve: 'smooth', width: 3 },
        markers: { size: 5 },
        grid: { borderColor: '#E3E7F0' },
        dataLabels: { enabled: false }
    };
    new ApexCharts(document.querySelector('#chart-elbow'), options).render();
}

function renderChartSilhouette(evaluasi, kTerpilih) {
    var kValues = Object.keys(evaluasi);
    var silhouette = kValues.map(function (k) { return evaluasi[k].silhouette; });
    var warna = kValues.map(function (k) {
        return parseInt(k, 10) === kTerpilih ? '#12876B' : '#2F6FED';
    });

    var options = {
        chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Silhouette Score', data: silhouette }],
        xaxis: { categories: kValues.map(function (k) { return 'K=' + k; }) },
        plotOptions: { bar: { columnWidth: '55%', borderRadius: 5, distributed: true } },
        colors: warna,
        legend: { show: false },
        grid: { borderColor: '#E3E7F0' },
        dataLabels: {
            enabled: true,
            style: { fontSize: '10px' },
            formatter: function (val) { return val.toFixed(3); }
        }
    };
    new ApexCharts(document.querySelector('#chart-silhouette'), options).render();
}

function renderChartDistribusiCluster(dataCluster) {
    var kategori = dataCluster.map(function (item) { return 'Cluster ' + item.KMeans_Cluster; });
    var jumlah = dataCluster.map(function (item) { return parseInt(item.jumlah_customer, 10); });
    var namaSegmen = dataCluster.map(function (item) { return item.Segment_Name; });

    var options = {
        chart: {
            type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'Inter, sans-serif',
            events: {
                dataPointSelection: function (event, chartContext, config) {
                    var cluster = dataCluster[config.dataPointIndex];
                    muatDetailCluster(cluster.KMeans_Cluster, cluster.Segment_Name);
                }
            }
        },
        series: [{ name: 'Jumlah Customer', data: jumlah }],
        xaxis: { categories: kategori },
        plotOptions: { bar: { borderRadius: 6, columnWidth: '48%' } },
        colors: ['#2F5FE0'],
        legend: { show: false },
        dataLabels: {
            enabled: true, style: { fontSize: '11px', fontWeight: 600 },
            formatter: function (val) { return val.toLocaleString('id-ID'); }
        },
        grid: { borderColor: '#E3E7F0' },
        tooltip: {
            y: {
                formatter: function (val, opts) {
                    return val.toLocaleString('id-ID') + ' customer — ' + namaSegmen[opts.dataPointIndex] + ' (klik untuk detail)';
                }
            }
        }
    };
    new ApexCharts(document.querySelector('#chart-kmeans-distribusi'), options).render();
}

function muatDetailCluster(clusterId, namaSegmen) {
    var hint  = document.getElementById('kmeans-detail-hint');
    var tbody = document.querySelector('#kmeans-detail-table tbody');

    hint.textContent = 'Memuat customer Cluster ' + clusterId + ' — ' + namaSegmen + ' ...';
    tbody.innerHTML = '';

    fetch('api/kmeans.php?cluster_id=' + encodeURIComponent(clusterId))
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json.status === 'error') {
                hint.textContent = 'Gagal memuat data: ' + json.message;
                return;
            }
            if (json.status === 'empty') {
                hint.textContent = 'Tidak ada customer pada Cluster ' + clusterId + '.';
                return;
            }
            hint.textContent = 'Menampilkan ' + json.data.length + ' customer pertama pada Cluster ' + clusterId + ' — ' + namaSegmen + ' (diurutkan dari Monetary tertinggi).';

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
