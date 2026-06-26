<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Productivity Metrics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; margin: 40px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .chart-box { width: 400px; margin: 0 auto; }
    </style>
</head>
<body>

<div class="container">
    <h2>Web Browsing Categorization (Real-time)</h2>
    <div class="chart-box">
        <canvas id="productivityChart"></canvas>
    </div>
</div>

<script>
const ctx = document.getElementById('productivityChart').getContext('2d');
let productivityChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Porn', 'Social Media', 'Communication', 'Productive', 'Other'],
        datasets: [{
            data: [0, 0, 0, 0, 0],
            backgroundColor: [
                '#e74c3c', // Red (Porn)
                '#e67e22', // Orange (Social Media)
                '#3498db', // Blue (Communication)
                '#2ecc71', // Green (Productive)
                '#95a5a6'  // Gray (Other)
            ]
        }]
    },
    options: { responsive: true }
});

// Function to update chart asynchronously
function updateChart() {
    fetch('data.php')
        .then(response => response.json())
        .then(data => {
            productivityChart.data.datasets[0].data = [
                data["Porn"],
                data["Social Media"],
                data["Communication"],
                data["Productive"],
                data["Other"]
            ];
            productivityChart.update();
        });
}

// Poll data every 3 seconds for real-time feel
setInterval(updateChart, 3000);
updateChart();
</script>
</body>
</html>
