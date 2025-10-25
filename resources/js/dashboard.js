//Toggle Sidebar 
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('collapsed');
}

//Event Listener untuk tombol toggle
document.getElementById('toggleBtn').addEventListener('click', toggleSidebar);

//Chart Options Umum
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { labels: { color: '#e0e0e0', font: { size: 12 } } },
        tooltip: {
            backgroundColor: 'rgba(0, 123, 255, 0.9)',
            titleColor: '#fff',
            bodyColor: '#fff',
            callbacks: {
                label: ctx => {
                    if (ctx.dataset.type === 'pie') {
                        return `${ctx.label}: Rp ${ctx.parsed.toLocaleString('id-ID')}`;
                    }
                    return `${ctx.dataset.label}: Rp ${ctx.parsed.y.toLocaleString('id-ID')}`;
                }
            }
        }
    },
    scales: {
        x: { ticks: { color: '#e0e0e0', font: { size: 12 } } },
        y: { ticks: { color: '#e0e0e0', font: { size: 12 } } }
    },
    animation: { duration: 1000, easing: 'easeInOutQuad' }
};

//Chart Penjualan per Hari
const salesPerDayCtx = document.getElementById('salesPerDayChart').getContext('2d');
new Chart(salesPerDayCtx, {
    type: 'line',
    data: {
        labels: chartData.salesPerDay.map(i => i.tanggal),
        datasets: [{
            label: 'Total Penjualan',
            data: chartData.salesPerDay.map(i => i.total),
            borderColor: '#00bfff',
            backgroundColor: 'rgba(0, 191, 255, 0.2)',
            tension: 0.4,
            pointBackgroundColor: '#00bfff',
            fill: true
        }]
    },
    options: chartOptions
});

//Chart Penjualan per Brand
const salesPerBrandCtx = document.getElementById('salesPerBrandChart').getContext('2d');
new Chart(salesPerBrandCtx, {
    type: 'bar',
    data: {
        labels: chartData.salesPerBrand.map(i => i.brand),
        datasets: [{
            label: 'Total Penjualan',
            data: chartData.salesPerBrand.map(i => i.total),
            backgroundColor: '#00bfff',
            borderColor: '#00bfff',
            hoverBackgroundColor: '#0056b3'
        }]
    },
    options: chartOptions
});

//Chart Penjualan per Cabang 
const salesPerBranchCtx = document.getElementById('salesPerBranchChart').getContext('2d');
new Chart(salesPerBranchCtx, {
    type: 'pie',
    data: {
        labels: chartData.salesPerBranch.map(i => i.cabang_penjualan),
        datasets: [{
            label: 'Total Penjualan',
            data: chartData.salesPerBranch.map(i => i.total),
            backgroundColor: ['#00bfff', '#1e90ff', '#4169e1', '#0000ff', '#191970'],
            borderColor: '#fff',
            borderWidth: 2,
            hoverOffset: 10,
            type: 'pie'
        }]
    },
    options: chartOptions
});
