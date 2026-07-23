document.addEventListener("DOMContentLoaded", function () {
    const contextEl = document.getElementById("analyticsChart");
    if (!contextEl) return;

    fetch("../api/dashboard-data.php")
        .then(res => res.json())
        .then(chartData => {
            if(chartData.error) return;
            new Chart(contextEl.getContext('2d'), {
                type: 'bar',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }).catch(err => console.error("Error drawing engine visualizations:", err));
});v