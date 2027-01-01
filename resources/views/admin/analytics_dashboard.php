<?php
/** @var array $stats */
$content = "<h1>Advanced Analytics Dashboard</h1>";
$content .= "<div style='display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;'>";
foreach ($stats as $key => $value) {
    $title = ucwords(str_replace('_', ' ', $key));
    $content .= "<div style='background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>";
    $content .= "<h3 style='margin: 0; font-size: 14px; color: #666;'>{$title}</h3>";
    $content .= "<p style='margin: 10px 0 0; font-size: 24px; font-weight: bold;'>{$value}</p>";
    $content .= "</div>";
}
$content .= "</div>";
$content .= "<div><canvas id='revenueChart' width='400' height='200'></canvas></div>";
$content .= "<script src='https://cdn.jsdelivr.net/npm/chart.js'></script>";
$content .= "<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Monthly Revenue (BDT)',
                data: [12000, 19000, 15000, 25000],
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                fill: false
            }]
        }
    });
</script>";

require __DIR__ . '/../layouts/app.php';
