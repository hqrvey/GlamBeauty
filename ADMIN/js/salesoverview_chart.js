const linechart = document.getElementById("lineChart");
const labels = Array.from({ length: 6 }, (_, i) =>
    new Date(2025, i).toLocaleString('default', { month: 'short' })
);

fetch("salesoverview.php")
.then((response) => {
    return response.json();
})
.then((data) => {
    showSalesOverviewChart(data, 'line')
});

function showSalesOverviewChart(chartData, type) {

    new Chart(linechart, {
        type: type,
        data: {
            labels: chartData.map(row => {
                const date = new Date(row.month + "-01");
                return date.toLocaleString('en-US', { month: 'short', year: 'numeric' });
            }),
            datasets: [{
                label: '',
                data: chartData.map(row => row.total_sales),
                fill: true,
                borderColor: '#e75480',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    ticks: {
                        stepSize: 5000,
                        color: '#777',
                        font: {
                            family: 'Poppins',
                            size: 12,
                            weight: '500'
                        }
                    },
                    grid: {
                        color: 'rgba(231,84,128,0.15)'
                    },
                    beginAtZero: true
                },
                x: {
                    ticks: {
                        color: '#777',
                        font: {
                            family: 'Poppins',
                            size: 12,
                            weight: '500'
                        },
                        maxRotation: 45,
                        minRotation: 45,
                        autoSkip: false
                    },
                    grid: {
                        color: 'rgba(231,84,128,0.15)'
                    }
                }
            }
        }
    });
}
