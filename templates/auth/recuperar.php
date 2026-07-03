    <main class="glass-panel">
        <section class="login-left">
            <div class="biometric-circle" style="border-color: #ff4444; box-shadow: inset 0 0 20px rgba(255, 68, 68, 0.1);">
                <div class="scanner-line" style="background: #ff4444; box-shadow: 0 0 12px #ff4444;"></div>
                <p style="color: #ff4444;">DECRYPT<br>MODE</p>
            </div>
        </section>

        <section class="login-right">
            <h2>Restauración</h2>
            <p class="subtitle">Protocolo de recuperación de llaves de cifrado.</p>

            <?php if (!empty($flash)): ?>
                <div class="flash-message flash-<?= $flash['type'] ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?route=procesar-recuperar" method="POST">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">Emita un pulso de restauración remota a su terminal enlazada.</p>
                <div class="form-group">
                    <label for="rec-email">Correo de Recuperación:</label>
                    <input type="email" id="rec-email" name="email" required placeholder="operador@astrocore.io">
                </div>
                <button type="submit" class="btn-submit" style="background: linear-gradient(45deg, #ff4444, #ff8888);">ENVIAR PULSO</button>
            </form>

            <div class="form-footer">
                <p><a href="index.php?route=login">Cancelar y regresar al panel base</a></p>
            </div>
        </section>
    </main>