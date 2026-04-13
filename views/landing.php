<?php
$baseUrl = 'index.php';
$statsUrl = $baseUrl; // Misma ruta base para el tracking
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Tu Tienda</title>
    <style>
        /* Paleta del sistema (layout.php / dashboard_layout.php) */
        :root {
            --bg: #0f0f14;
            --card: #1a1a24;
            --accent: #00d4aa;
            --accent-soft: rgba(0, 212, 170, .12);
            --text: #e8e8ed;
            --muted: #888;
            --border: #2a2a36;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

        /* ===== HEADER ===== */
        .header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .header-left { display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 280px; }
        .logo { font-size: 1.5rem; font-weight: 700; color: var(--accent); text-decoration: none; letter-spacing: -0.5px; }
        .search-wrapper { display: flex; align-items: center; gap: 0.5rem; flex: 1; max-width: 480px; }
        .search-input {
            flex: 1;
            padding: 0.6rem 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg);
            font-size: 0.95rem;
            color: var(--text);
        }
        .search-input::placeholder { color: var(--muted); }
        .search-input:focus { outline: none; border-color: var(--accent); }
        .search-btn {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 50%;
            background: var(--accent);
            color: var(--bg);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .search-btn:hover { filter: brightness(1.1); }
        .search-btn svg { width: 18px; height: 18px; }

        .header-nav { display: flex; align-items: center; gap: 1.25rem; }
        .header-nav a {
            color: var(--text);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            white-space: nowrap;
        }
        .header-nav a:hover { color: var(--accent); }
        .btn-login {
            background: var(--accent);
            color: var(--bg);
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: filter 0.2s;
        }
        .btn-login:hover { filter: brightness(1.1); }
        .cart-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
        }
        .cart-icon:hover { color: var(--accent); }
        .cart-icon svg { width: 22px; height: 22px; }

        /* ===== MAIN CONTENT ===== */
        .main { padding: 2rem; max-width: 1200px; margin: 0 auto; }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }
        .product-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            transition: box-shadow 0.2s;
        }
        .product-card:hover { box-shadow: 0 4px 20px rgba(0, 212, 170, .15); }
        .product-image {
            height: 180px;
            background: linear-gradient(135deg, var(--bg) 0%, #14141c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 2.5rem;
            position: relative;
        }
        .product-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-promo { background: var(--accent-soft); color: var(--accent); border: 1px solid var(--accent); }
        .badge-oferta { background: rgba(255, 107, 107, .2); color: #ff6b6b; border: 1px solid #ff6b6b; }
        .product-info { padding: 1rem; }
        .product-brand { font-size: 0.75rem; color: var(--muted); margin-bottom: 0.2rem; }
        .product-name { font-size: 0.95rem; font-weight: 600; margin-bottom: 0.5rem; line-height: 1.3; color: var(--text); }
        .product-price-wrap { margin-bottom: 0.75rem; }
        .product-price { font-size: 1.25rem; font-weight: 700; color: var(--accent); }
        .product-price-old { font-size: 0.9rem; color: var(--muted); text-decoration: line-through; margin-left: 0.5rem; }
        .product-meta { font-size: 0.75rem; color: var(--muted); margin-bottom: 0.75rem; }
        .product-online { font-size: 0.7rem; color: var(--accent); font-weight: 600; margin-bottom: 0.25rem; }
        .btn-buy {
            width: 100%;
            padding: 0.65rem;
            background: var(--accent);
            color: var(--bg);
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: filter 0.2s;
        }
        .btn-buy:hover { filter: brightness(1.1); }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 3rem;
            padding: 1.5rem 2rem;
            background: var(--card);
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.85rem;
            color: var(--muted);
        }

        @media (max-width: 768px) {
            .header { padding: 1rem; }
            .header-left { flex-direction: column; align-items: stretch; }
            .search-wrapper { max-width: none; }
            .header-nav { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-left">
            <a href="<?= htmlspecialchars($baseUrl) ?>" class="logo">MiTienda</a>
            <div class="search-wrapper">
                <input type="search" class="search-input" placeholder="¿Qué estás buscando?" aria-label="Buscar">
                <button type="button" class="search-btn" aria-label="Buscar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>
        </div>
        <nav class="header-nav">
            <a href="#">Mis pedidos</a>
            <a href="#">Mi cuenta</a>
            <a href="<?= htmlspecialchars($baseUrl) ?>?action=login">Ver estadísticas</a>
            <a href="<?= htmlspecialchars($baseUrl) ?>?action=login" class="btn-login">Iniciar Sesión</a>
            <a href="#" class="cart-icon" aria-label="Carrito">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </a>
        </nav>
    </header>

    <main class="main">
        <div class="products-grid">
            <article class="product-card">
                <div class="product-image"><span>🧊</span><span class="product-badge badge-promo">En promoción</span></div>
                <div class="product-info">
                    <div class="product-brand">INDURAMA</div>
                    <h3 class="product-name">Congeladora CI-300 292L</h3>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 899</span>
                        <span class="product-price-old">S/ 949</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="congeladora-ci-300" data-product-name="Congeladora CI-300 292L">Comprar</button>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image"><span>📱</span><span class="product-badge badge-oferta">Oferta</span></div>
                <div class="product-info">
                    <div class="product-brand">ZTE</div>
                    <h3 class="product-name">Nubia Neo 3 256GB</h3>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 599</span>
                        <span class="product-price-old">S/ 699</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="nubia-neo-3" data-product-name="Nubia Neo 3 256GB">Comprar</button>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image"><span>❄️</span><span class="product-badge badge-promo">En promoción</span></div>
                <div class="product-info">
                    <div class="product-brand">INDURAMA</div>
                    <h3 class="product-name">Refrigeradora RI-450PL 324L</h3>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 1,049</span>
                        <span class="product-price-old">S/ 1,299</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="refrigeradora-ri-450pl" data-product-name="Refrigeradora RI-450PL 324L">Comprar</button>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image"><span>🥛</span></div>
                <div class="product-info">
                    <div class="product-brand">Gloria</div>
                    <h3 class="product-name">Leche Gloria Light pk 6 x 390 g</h3>
                    <div class="product-online">Precio online</div>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 21.90</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="leche-gloria-light" data-product-name="Leche Gloria Light pk 6 x 390 g">Comprar</button>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image"><span>🍪</span></div>
                <div class="product-info">
                    <div class="product-brand">Ritz</div>
                    <h3 class="product-name">Galletas Ritz Original paq 6 unid</h3>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 3.70</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="galletas-ritz" data-product-name="Galletas Ritz Original paq 6 unid">Comprar</button>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image"><span>🍝</span></div>
                <div class="product-info">
                    <div class="product-brand">La Molisana</div>
                    <h3 class="product-name">Fideo Spaghetti / Linguine 1kg</h3>
                    <div class="product-meta">Precio válido del 1 al 3 de marzo</div>
                    <div class="product-price-wrap">
                        <span class="product-price">S/ 4.20</span>
                    </div>
                    <button type="button" class="btn-buy" data-product-key="fideo-linguine" data-product-name="Fideo Spaghetti / Linguine 1kg">Comprar</button>
                </div>
            </article>
        </div>
    </main>

    <footer class="footer">
        © <?= date('Y') ?> MiTienda — Todos los derechos reservados
    </footer>
    <script>
        (function() {
            // Registrar visita al cargar la landing
            fetch('<?= htmlspecialchars($statsUrl) ?>?action=record-landing-visit', { method: 'GET', credentials: 'same-origin' }).catch(function() {});

            // Registrar clic en Comprar
            document.querySelectorAll('.btn-buy').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var key = this.getAttribute('data-product-key');
                    var name = this.getAttribute('data-product-name') || '';
                    if (key) {
                        fetch('<?= htmlspecialchars($statsUrl) ?>?action=record-product-click&product=' + encodeURIComponent(key) + '&name=' + encodeURIComponent(name), { method: 'GET', credentials: 'same-origin' }).catch(function() {});
                    }
                });
            });
        })();
    </script>
</body>
</html>
