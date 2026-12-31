/**
 * assets/js/overview.js
 * ------------------------------------------------------------------
 * Merender dua grafik di halaman Overview memakai ApexCharts.
 *
 * Data TIDAK dibuat di file ini -- data berasal dari query PHP di
 * pages/overview.php, dikirim lewat window.__overviewData (lihat
 * tag <script> di bagian bawah pages/overview.php).
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    if (!window.__overviewData) {
        return;
    }

    renderChartSegmenRfm(window.__overviewData.segmenRfm);
    renderChartClusterKmeans(window.__overviewData.clusterKmeans);
});

/**
 * Grafik distribusi 8 segmen RFM Rule-Based.
 * Warna batang mengikuti kategori Monetary (M_Category) tiap segmen:
 * teal untuk M = Atas (nilai tinggi), amber untuk M = Bawah (nilai
 * rendah) -- warna di sini punya makna, bukan dekorasi acak.
 */
function renderChartSegmenRfm(dataSegmen) {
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
            height: 340,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
            animations: { easing: 'easeout', speed: 500 }
        },
        series: [{ name: 'Jumlah Customer', data: jumlah }],
        xaxis: {
            categories: kategori,
            labels: { style: { fontSize: '11.5px' } }
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 4,
                distributed: true,
                barHeight: '65%'
            }
        },
        colors: warna,
        legend: { show: false },
        dataLabels: {
            enabled: true,
            style: { fontSize: '11px', fontWeight: 600 },
            formatter: function (val) {
                return val.toLocaleString('id-ID');
            }
        },
        grid: { borderColor: '#E3E7F0' },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val.toLocaleString('id-ID') + ' customer';
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector('#chart-rfm-overview'), options);
    chart.render();
}

/**
 * Grafik distribusi 4 cluster K-Means.
 * Memakai satu warna primer konsisten karena grafik ini murni
 * menunjukkan jumlah, bukan perbandingan tingkat nilai per kategori.
 */
function renderChartClusterKmeans(dataCluster) {
    var kategori = dataCluster.map(function (item) {
        return 'Cluster ' + item.KMeans_Cluster;
    });

    var jumlah = dataCluster.map(function (item) {
        return parseInt(item.jumlah_customer, 10);
    });

    var namaSegmen = dataCluster.map(function (item) {
        return item.Segment_Name;
    });

    var options = {
        chart: {
            type: 'bar',
            height: 340,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
            animations: { easing: 'easeout', speed: 500 }
        },
        series: [{ name: 'Jumlah Customer', data: jumlah }],
        xaxis: {
            categories: kategori,
            labels: { style: { fontSize: '12px' } }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                borderRadius: 6,
                columnWidth: '48%'
            }
        },
        colors: ['#2F5FE0'],
        legend: { show: false },
        dataLabels: {
            enabled: true,
            style: { fontSize: '11px', fontWeight: 600 },
            formatter: function (val) {
                return val.toLocaleString('id-ID');
            }
        },
        grid: { borderColor: '#E3E7F0' },
        tooltip: {
            y: {
                formatter: function (val, opts) {
                    var nama = namaSegmen[opts.dataPointIndex];
                    return val.toLocaleString('id-ID') + ' customer — ' + nama;
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector('#chart-kmeans-overview'), options);
    chart.render();
}
