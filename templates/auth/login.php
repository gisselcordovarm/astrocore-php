    <main class="glass-panel">
        <section class="login-left">
            <div class="biometric-circle">
                <div class="scanner-line"></div>
                <p>SECURE<br>NODE</p>
            </div>
        </section>

        <section class="login-right">
            <h2>AstroCore</h2>
            <p class="subtitle">Inicializa enlace seguro con la nube neuronal.</p>

            <?php if (!empty($flash)): ?>
                <div class="flash-message flash-<?= $flash['type'] ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?route=procesar-login" method="POST">
                <div class="form-group">
                    <label for="login-email">Identity Link:</label>
                    <input type="email" id="login-email" name="email" required placeholder="operador@astrocore.io" autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="login-pass">Access Key:</label>
                    <input type="password" id="login-pass" name="password" required placeholder="••••••••••••" autocomplete="current-password">
                </div>
                <button type="submit" class="btn-submit">ESTABLECER LINK</button>
            </form>

            <div class="form-footer">
                <p>¿Nuevo en el sector? <a href="index.php?route=registro">Registrar Nodo</a></p>
                <p><a href="index.php?route=recuperar" class="recovery-link">¿Olvidaste tu llave?</a></p>
            </div>
        </section>
    </main>
