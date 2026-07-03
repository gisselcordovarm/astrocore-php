    <?php
/**
 * Variables inyectadas por el Controlador
 * @var string $hash_sesion
 * @var string $nombre_usuario
 */
?>

    <main class="glass-panel dashboard">
        <header class="dash-header">
            <div>
                <h2 style="margin:0; font-size: 24px;">NODO PRINCIPAL</h2>
                <span style="color: var(--text-muted); font-size: 12px; letter-spacing: 2px;">TOKEN_AUTH: <?= strtoupper($hash_sesion) ?></span>
            </div>
            <div class="dash-status">
                <div class="led"></div>
                ENLACE ESTABLE
            </div>
        </header>

        <div class="terminal-box" id="terminal">
            <span id="typewriter-text"></span><span class="cursor"></span>
        </div>
        <br>

        <section class="dash-grid">
            <article class="dash-card">
                <h3>Latencia Cuántica</h3>
                <p>12 ms</p>
            </article>
            <article class="dash-card">
                <h3>Nodos Activos</h3>
                <p>2,048</p>
            </article>
            <article class="dash-card">
                <h3>Integridad de Cifrado</h3>
                <p style="color: var(--success-color);">SHA-512</p>
            </article>
        </section>

        <a href="index.php?route=logout" class="btn-disconnect">TERMINAR ENLACE</a>
    </main>

    <script>
        const texto = '> Descargando paquetes desde la nube neuronal...\n> Sincronización biométrica aprobada.\n> Bienvenido de vuelta, Operador [<?= $nombre_usuario ?>].';
        let i = 0;
        function escribirTexto() {
            if (i < texto.length) {
                let char = texto.charAt(i);
                document.getElementById('typewriter-text').innerHTML += (char === '\n') ? '<br>' : char;
                i++;
                setTimeout(escribirTexto, 25);
            }
        }
        window.onload = escribirTexto;
    </script>
