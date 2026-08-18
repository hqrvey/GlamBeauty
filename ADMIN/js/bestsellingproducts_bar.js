const barchart = document.getElementById('barChart');

fetch("bestsellingproducts.php")
.then((response) => {
    return response.json();
})
.then((data) => {
    showBestSellingProds(data, 'bar')
});

function showBestSellingProds(barData, type) {

    new Chart(barchart, {
        type: type,
        data: {
            labels: barData.map(row => row.productName),
            datasets: [{
                label: '',
                data: barData.map(row => row.total_sales),

                backgroundColor: '#e75480',
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    ticks: {
                        color: '#777',
                        font: {
                            family: 'Poppins',
                            size: 15,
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
                        maxRotation: 50,
                        minRotation: 50,
                        autoSkip: false
                    },
                    grid: {
                        color: 'rgba(231,84,128,0.15)'
                    },
                }
            }
        }
    });

}