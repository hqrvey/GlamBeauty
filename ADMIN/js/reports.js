        Chart.defaults.font.family = 'Poppins';
        Chart.defaults.color = '#999';

        const linechart = document.getElementById("salesChart");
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
                        color: '#e75480',
                        pointStyle: 'circle',
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        datalabels: { display: false }
                    },
                    scales: {
                        y: {
                            ticks: {
                                stepSize: 5000, 
                                color: '#777',
                                font: {
                                    family: 'Poppins',
                                    size: 13,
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
                                    size: 13,
                                    weight: '500'
                                },
                                maxRotation: 25,
                                minRotation: 25,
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

        function safeFetch(url) {
            return fetch(url)
                .then(async res => {
                    const text = await res.text();

                    console.log("📡 URL:", url);
                    console.log("📦 RAW RESPONSE:", text);

                    // ❗ If server returns HTML error page, stop immediately
                    if (!res.ok) {
                        throw new Error(url + " HTTP ERROR " + res.status);
                    }

                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error("❌ JSON PARSE FAILED FOR:", url);
                        throw new Error(url + " returned invalid JSON");
                    }
                });
        }

        // ── Export to Word (.doc) ─────────────────────

        function exportWord() {
        Promise.all([
            safeFetch("salesoverview.php"),
            safeFetch("orderstatusdonut.php"),
            safeFetch("bestsellingproducts.php"),
            safeFetch("recentorders.php")
        ])
        .then(([salesData, orderSummary, bestSellers, recentOrders]) => {
            // --- Sales Overview ---
            let totalSales = 0;

            const salesRows = salesData.map(row => {
            totalSales += parseFloat(row.total_sales || 0);
            return `
                <tr>
                <td>${row.month}</td>
                <td>&#8369;${Number(row.total_sales).toLocaleString()}</td>
                </tr>`;
            }).join("");

            const salesTable = `
            <h2>Sales Overview (Monthly Revenue)</h2>
            <p class="section-note">
                Chart not available in Word export. See the web report for the interactive Sales Overview chart.
            </p>
            <table class="data">
                <tr><th>Month</th><th>Revenue</th></tr>
                ${salesRows}
                <tr>
                <td><strong>Total</strong></td>
                <td><strong>&#8369;${totalSales.toLocaleString()}</strong></td>
                </tr>
            </table>
            `;

            // --- Order Summary ---
            let totalOrders = orderSummary.reduce((sum, row) => sum + parseInt(row.total, 10), 0);
            const orderRows = orderSummary.map(row => {
            const percentage = totalOrders > 0
                    ? ((row.total / totalOrders) * 100).toFixed(1)
                    : 0;
            return `
                <tr>
                <td>${row.orderStatus}</td>
                <td>${row.total}</td>
                <td>${percentage}%</td>
                </tr>`;
            }).join("");
            const orderTable = `
            <h2>Order Summary</h2>
            <table class="data">
                <tr><th>Status</th><th>Count</th><th>Percentage</th></tr>
                ${orderRows}
                <tr><td><strong>Total</strong></td><td><strong>${totalOrders}</strong></td><td><strong>100%</strong></td></tr>
            </table>
            `;

            // --- Best Sellers ---
            const bestRows = bestSellers.map((row, i) => `
            <tr>
                <td>${i+1}</td>
                <td>${row.productName}</td>
                <td>${row.total_sales}</td>
            </tr>`).join("");
            const bestTable = `
            <h2>Best Selling Products</h2>
            <table class="data">
                <tr><th>#</th><th>Product</th><th>Units Sold</th></tr>
                ${bestRows}
            </table>
            `;

            // --- Recent Orders ---
            const recentRows = recentOrders.map(row => `
            <tr>
                <td>${row.orderID}</td>
                <td>${row.customer_name}</td>
                <td>${row.products}</td>
                <td>&#8369;${Number(row.totalAmount).toLocaleString()}</td>
                <td>${row.payment_method || ""}</td>
                <td>${row.orderStatus}</td>
                <td>${new Date(row.orderDate).toLocaleDateString()}</td>
            </tr>`).join("");
            const recentTable = `
            <div class="page-break"></div>
            <h2>Recent Orders</h2>
            <table class="data">
                <tr><th>Order ID</th><th>Customer</th><th>Products</th><th>Amount</th><th>Payment</th><th>Status</th><th>Date</th></tr>
                ${recentRows}
            </table>
            `;

            // --- Put it all together ---
            const html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                    xmlns:w="urn:schemas-microsoft-com:office:word"
                    xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="utf-8">
                <title>Soft Glam Reports</title>
                <style>
                body { font-family: Arial, sans-serif; font-size: 11pt; color: #333; margin: 40px; }
                h1   { font-size: 18pt; color: #e75480; margin-bottom: 4px; }
                h2   { font-size: 13pt; color: #e75480; border-bottom: 2px solid #ffe6ef; padding-bottom: 4px; margin-top: 24px; }
                table.data { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 10pt; }
                table.data th { background: #ffe6ef; color: #e75480; padding: 8px 10px; text-align: left; }
                table.data td { padding: 8px 10px; border-bottom: 1px solid #eee; vertical-align: top; }
                .page-break {
                    page-break-before: always;
                    break-before: page;
                }
                </style>
            </head>
            <body>
                <h1>Reports Overview</h1>
                ${salesTable}
                ${orderTable}
                ${bestTable}
                ${recentTable}
            </body>
            </html>
            `;

            const blobContainer = document.createElement("div");
blobContainer.innerHTML = html;

// keep styles exactly like your Word export
blobContainer.style.fontFamily = "Arial, sans-serif";

document.body.appendChild(blobContainer);

const opt = {
    margin: 0.5,
    filename: 'SoftGlam_Report.pdf',
    image: { type: 'jpeg', quality: 1 },
    html2canvas: {
        scale: 2,
        useCORS: true,
        scrollY: 0
    },
    jsPDF: {
        unit: 'in',
        format: 'a4',
        orientation: 'portrait'
    },
    pagebreak: {
        mode: ['css', 'legacy']
    }
};

html2pdf()
    .set(opt)
    .from(blobContainer)
    .save()
    .then(() => {
        document.body.removeChild(blobContainer);
    });
        }).catch(err => console.error("Export error:", err));
    }

    Chart.register(ChartDataLabels);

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
                },
                datalabels: {
                    color: '#ffffff'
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