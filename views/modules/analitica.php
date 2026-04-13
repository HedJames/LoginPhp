<?php
$totalLandingVisits = $totalLandingVisits ?? 0;
$totalProductClicks = $totalProductClicks ?? 0;
$productClicks = $productClicks ?? [];
$metrics = $metrics ?? [
    'total_visits' => 0,
    'unique_sessions' => 0,
    'registered_users' => 0,
    'pages_per_session' => 0,
];
$trafficSeries = $trafficSeries ?? [12, 8, 6, 9, 11, 7, 13];
$pagesSeries = $pagesSeries ?? [
    ['label' => '/home', 'value' => 48],
    ['label' => '/dashboard', 'value' => 32],
    ['label' => '/rrhh', 'value' => 22],
    ['label' => '/soporte', 'value' => 18],
    ['label' => '/comunidad', 'value' => 12],
];
$deviceSeries = $deviceSeries ?? [
    ['label' => 'Desktop', 'value' => 72],
    ['label' => 'Móvil', 'value' => 22],
    ['label' => 'Tablet', 'value' => 6],
];

$maxTraffic = max($trafficSeries) ?: 1;
$points = [];
$count = count($trafficSeries);
$width = 640;
$height = 220;
$padding = 20;
foreach ($trafficSeries as $i => $value) {
    $x = $padding + ($count > 1 ? ($i * (($width - 2 * $padding) / ($count - 1))) : 0);
    $y = $height - $padding - (($value / $maxTraffic) * ($height - 2 * $padding));
    $points[] = $x . ',' . $y;
}
$polyline = implode(' ', $points);
$lastPoint = $points ? end($points) : '0,0';
?>

<style>
    .analytics-grid { display: grid; grid-template-columns: repeat(4, minmax(170px, 1fr)); gap: 1rem; }
    .stat-card { background: var(--card); border: 1px solid var(--border); padding: 1rem; border-radius: 12px; }
    .stat-card h3 { font-size: .8rem; color: var(--muted); margin: 0 0 .35rem; }
    .stat-value { font-size: 1.6rem; font-weight: 700; display: block; }
    .stat-footer { font-size: .75rem; color: var(--muted); margin-top: .35rem; }

    .chart-container { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.25rem; margin-top: 1.25rem; }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .chart-header select { background-color: #1a1d21; color: #fff; border: 1px solid #333; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 12px; }
    .chart-grid { stroke: rgba(255,255,255,.06); stroke-width: 1; }
    .chart-line { fill: none; stroke: #00d4aa; stroke-width: 3; }
    .chart-fill { fill: rgba(0, 212, 170, .12); }

    .two-col { display: grid; grid-template-columns: 1.2fr .8fr; gap: 1rem; }
    .bar-list { display: flex; flex-direction: column; gap: .6rem; }
    .bar-row { display: grid; grid-template-columns: 120px 1fr 40px; align-items: center; gap: .6rem; font-size: .8rem; }
    .bar { height: 8px; border-radius: 999px; background: rgba(255,255,255,.08); overflow: hidden; }
    .bar span { display: block; height: 100%; background: #00d4aa; }

    .donut { width: 170px; height: 170px; border-radius: 50%; background: conic-gradient(#00d4aa 0 72%, #4facfe 72% 94%, #8b5cf6 94% 100%); margin: 0 auto; position: relative; }

    .landing-stats-grid { display: grid; grid-template-columns: repeat(2, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem; }
    .product-clicks-table { width: 100%; border-collapse: collapse; margin-top: .75rem; font-size: .9rem; }
    .product-clicks-table th, .product-clicks-table td { padding: .6rem 1rem; text-align: left; border-bottom: 1px solid var(--border); }
    .product-clicks-table th { font-size: .75rem; color: var(--muted); text-transform: uppercase; }
    .product-clicks-table .num { font-weight: 600; color: var(--accent); }
    .empty-state { text-align: center; padding: 2rem; color: var(--muted); font-size: .9rem; }
    .donut::after { content: ''; position: absolute; inset: 24px; background: var(--card); border-radius: 50%; }
    .legend { display: flex; flex-direction: column; gap: .4rem; margin-top: 1rem; font-size: .8rem; }
    .legend span { display: inline-flex; align-items: center; gap: .4rem; color: var(--muted); }
    .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

    @media (max-width: 1100px) {
        .analytics-grid { grid-template-columns: repeat(2, minmax(160px, 1fr)); }
        .two-col { grid-template-columns: 1fr; }
    }
</style>

<div class="analytics-grid">
    <div class="stat-card">
        <h3>Total de Visitas</h3>
        <span class="stat-value"><?= (int) $metrics['total_visits'] ?></span>
        <div class="stat-footer">Páginas vistas en el período</div>
    </div>
    <div class="stat-card">
        <h3>Sesiones Únicas</h3>
        <span class="stat-value"><?= (int) $metrics['unique_sessions'] ?></span>
        <div class="stat-footer">Visitantes por sesión</div>
    </div>
    <div class="stat-card">
        <h3>Usuarios Registrados</h3>
        <span class="stat-value"><?= (int) $metrics['registered_users'] ?></span>
        <div class="stat-footer">Usuarios autenticados activos</div>
    </div>
    <div class="stat-card">
        <h3>Págs. por Sesión</h3>
        <span class="stat-value"><?= htmlspecialchars((string) $metrics['pages_per_session']) ?></span>
        <div class="stat-footer">Promedio de navegación</div>
    </div>
</div>

<div class="chart-container">
    <div class="chart-header">
        <h3>Tráfico en el Tiempo</h3>
        <select>
            <option>Últimos 7 días</option>
            <option>Últimos 30 días</option>
        </select>
    </div>
    <svg width="100%" height="<?= $height ?>" viewBox="0 0 <?= $width ?> <?= $height ?>" preserveAspectRatio="none">
        <line class="chart-grid" x1="0" y1="<?= $height - 40 ?>" x2="<?= $width ?>" y2="<?= $height - 40 ?>"/>
        <line class="chart-grid" x1="0" y1="<?= $height - 90 ?>" x2="<?= $width ?>" y2="<?= $height - 90 ?>"/>
        <line class="chart-grid" x1="0" y1="<?= $height - 140 ?>" x2="<?= $width ?>" y2="<?= $height - 140 ?>"/>
        <polygon class="chart-fill" points="<?= $polyline ?> <?= $lastPoint ?> <?= $padding . ',' . ($height - $padding) ?>"/>
        <polyline class="chart-line" points="<?= $polyline ?>"/>
    </svg>
</div>

<div class="chart-container two-col">
    <div>
        <h3>Páginas Más Visitadas</h3>
        <div class="bar-list">
            <?php foreach ($pagesSeries as $page): ?>
                <?php $percent = min(100, max(0, (int) $page['value'])); ?>
                <div class="bar-row">
                    <span><?= htmlspecialchars($page['label']) ?></span>
                    <div class="bar"><span style="width: <?= $percent ?>%"></span></div>
                    <strong><?= $percent ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div>
        <h3>Dispositivos</h3>
        <div class="donut"></div>
        <div class="legend">
            <span><i class="dot" style="background:#00d4aa"></i><?= htmlspecialchars($deviceSeries[0]['label'] ?? 'Desktop') ?> <?= (int) ($deviceSeries[0]['value'] ?? 0) ?>%</span>
            <span><i class="dot" style="background:#4facfe"></i><?= htmlspecialchars($deviceSeries[1]['label'] ?? 'Móvil') ?> <?= (int) ($deviceSeries[1]['value'] ?? 0) ?>%</span>
            <span><i class="dot" style="background:#8b5cf6"></i><?= htmlspecialchars($deviceSeries[2]['label'] ?? 'Tablet') ?> <?= (int) ($deviceSeries[2]['value'] ?? 0) ?>%</span>
        </div>
    </div>
</div>

<div class="chart-container" style="margin-top: 1.5rem;">
    <h3 style="margin: 0 0 1rem;">Estadísticas de la Landing</h3>
    <div class="landing-stats-grid">
        <div class="stat-card">
            <h3>Visitas a la Landing</h3>
            <span class="stat-value"><?= (int) $totalLandingVisits ?></span>
            <div class="stat-footer">Cada vez que alguien entra a la página principal</div>
        </div>
        <div class="stat-card">
            <h3>Clics en Comprar</h3>
            <span class="stat-value"><?= (int) $totalProductClicks ?></span>
            <div class="stat-footer">Total de clics en el botón Comprar</div>
        </div>
    </div>
    <h4 style="margin: 1.25rem 0 .5rem; font-size: .95rem;">Clics por producto</h4>
    <?php if (empty($productClicks)): ?>
        <div class="empty-state">Aún no hay clics registrados. Los clics se cuentan cuando los visitantes hacen clic en "Comprar" en la landing.</div>
    <?php else: ?>
        <table class="product-clicks-table">
            <thead><tr><th>Producto</th><th style="width: 80px;">Clics</th></tr></thead>
            <tbody>
                <?php foreach ($productClicks as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['product_name'] ?: $row['product_key']) ?></td>
                        <td class="num"><?= (int) $row['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>