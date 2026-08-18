const donut = document.getElementById("donutChart");
const statusColors = {
    "Completed": "#7bdc91",
    "Pending": "#f6d46b",
    "Cancelled": "#fd5a6a"
};

fetch("orderstatusdonut.php")
    .then((response) => {
        return response.json();
    })
    .then((data) => {
        showOrderStatus(data, 'doughnut')
        console.log(data);
    });

function showOrderStatus(donutData, type) {
    new Chart(donut, {
        type: type,
        data: {
            labels: donutData.map(row => row.orderStatus),
            datasets: [{
                data: donutData.map(row => row.total),

                backgroundColor: donutData.map(row => statusColors[row.orderStatus]),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    },
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 14
                    },
                    formatter: (value) => {
                        return value;
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });
}