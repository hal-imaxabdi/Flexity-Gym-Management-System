document.addEventListener('DOMContentLoaded', function() {
    // Get chart data from the data attribute
    const chartContainer = document.getElementById('healthChart');
    const chartData = JSON.parse(chartContainer.dataset.chart);

    // Extract data
    const { dates, weightData, bmiData, heartRateData } = chartData;

    // Initialize Chart.js
    const ctx = chartContainer.getContext('2d');
    const healthChart = new Chart(ctx, {
        type: 'line', // Step 1: Set chart type to line
        data: {
            labels: dates, // Step 2: X-axis labels (dates)
            datasets: [
                {
                    label: 'Weight (kg)', // Step 3: First dataset
                    data: weightData,
                    borderColor: '#ff4d4d',
                    backgroundColor: 'rgba(255, 77, 77, 0.1)',
                    tension: 0.3, // Smooth curves
                    fill: true, // Fill area under line
                    yAxisID: 'y' // Associate with left Y-axis
                },
                {
                    label: 'BMI',
                    data: bmiData,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'y'
                },
                {
                    label: 'Heart Rate (bpm)',
                    data: heartRateData,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'y1' // Associate with right Y-axis
                }
            ]
        },
        options: {
            responsive: true, // Step 4: Make chart responsive
            maintainAspectRatio: false,
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)' // Step 5: Customize X-axis grid
                    },
                    ticks: {
                        color: '#aaa'
                    }
                },
                y: {
                    position: 'left', // Step 6: Left Y-axis for Weight and BMI
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: '#aaa'
                    },
                    title: {
                        display: true,
                        text: 'Weight / BMI',
                        color: '#fff'
                    }
                },
                y1: {
                    position: 'right', // Step 7: Right Y-axis for Heart Rate
                    grid: {
                        display: false // Avoid duplicate grid lines
                    },
                    ticks: {
                        color: '#aaa'
                    },
                    title: {
                        display: true,
                        text: 'Heart Rate (bpm)',
                        color: '#fff'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#fff' // Step 8: Customize legend
                    }
                },
                tooltip: {
                    mode: 'index', // Show all dataset values at once
                    intersect: false,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)' // Step 9: Customize tooltips
                }
            }
        }
    });

   
});