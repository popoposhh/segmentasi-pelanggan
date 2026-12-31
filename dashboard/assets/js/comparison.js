/**
 * assets/js/comparison.js
 * ------------------------------------------------------------------
 * Heatmap 8x4 dan grafik distribusi berdampingan, seluruhnya
 * diturunkan dari satu sumber: window.__comparisonData (crosstab
 * flat list dari pages/comparison.php).
 * ------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
    if (!window.__comparisonData) {
        return;
    }
    var crosstab = window.__comparisonData;
    var total = crosstab.reduce(function (sum, row) { return sum + parseInt(row.jumlah_customer, 10); }, 0);

    renderHeatmap(crosstab, total);
    renderDistribusiKecilRfm(crosstab);
    renderDistribusiKecilKmeans(crosstab);
});

/**
 * Susun crosstab flat menjadi matriks 8 (segmen) x 4 (cluster)
 * untuk format series ApexCharts heatmap.
 */
function renderHeatmap(crosstab, total) {
    var urutanSegmen = [];
    crosstab.forEach(function (row) {
        if (urutanSegmen.indexOf(row.kode_pola) === -1) {
            urutanSegmen.push(row.kode_pola);
        }
    });

    var series = urutanSegmen.map(function (kodePola) {
        var dataBaris = [0, 1, 2, 3].map(function (clusterId) {
            var cell = crosstab.find(function (r) {
                return r.kode_pola === kodePola && parseInt(r.KMeans_Cluster, 10) === clusterId;
            });
            return { x: 'Cluster ' + clusterId, y: cell ? parseInt(cell.jumlah_customer, 10) : 0 };
        });
        return { name: kodePola, data: dataBaris };
    });

    var options = {
        chart: { type: 'heatmap', height: 420, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: series,
        dataLabels: { enabled: true, style: { fontSize: '11px' } },
        colors: ['#2F5FE0'],
        plotOptions: {
            heatmap: {
                radius: 3,
                colorScale: {
                    ranges: [
                        { from: 0, to: 50, color: '#E8EDFC' },
                        { from: 51, to: 300, color: '#A9BEF5' },
                        { from: 301, to: 800, color: '#5C82E8' },
                        { from: 801, to: 3000, color: '#2F5FE0' }
                    ]
                }
            }
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    var pct = total > 0 ? ((val / total) * 100).toFixed(2) : 0;
                    return val.toLocaleString('id-ID') + ' customer (' + pct + '% dari total)';
                }
            }
        }
    };

    new ApexCharts(document.querySelector('#chart-heatmap'), options).render();
}

function renderDistribusiKecilRfm(crosstab) {
    var agregat = {};
    crosstab.forEach(function (row) {
        var key = row.kode_pola;
        agregat[key] = (agregat[key] || 0) + parseInt(row.jumlah_customer, 10);
    });

    var kategori = Object.keys(agregat);
    var nilai = kategori.map(function (k) { return agregat[k]; });

    var options = {
        chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Jumlah Customer', data: nilai }],
        xaxis: { categories: kategori },
        plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
        colors: ['#2F6FED'],
        legend: { show: false },
        dataLabels: { enabled: false },
        grid: { borderColor: '#E3E7F0' }
    };
    new ApexCharts(document.querySelector('#chart-distribusi-rfm-small'), options).render();
}

function renderDistribusiKecilKmeans(crosstab) {
    var agregat = {};
    crosstab.forEach(function (row) {
        var key = 'Cluster ' + row.KMeans_Cluster;
        agregat[key] = (agregat[key] || 0) + parseInt(row.jumlah_customer, 10);
    });

    var kategori = Object.keys(agregat);
    var nilai = kategori.map(function (k) { return agregat[k]; });

    var options = {
        chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        series: [{ name: 'Jumlah Customer', data: nilai }],
        xaxis: { categories: kategori },
        plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
        colors: ['#12876B'],
        legend: { show: false },
        dataLabels: { enabled: false },
        grid: { borderColor: '#E3E7F0' }
    };
    new ApexCharts(document.querySelector('#chart-distribusi-kmeans-small'), options).render();
}
