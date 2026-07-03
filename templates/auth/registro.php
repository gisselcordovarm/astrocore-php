    <main class="glass-panel">
        <section class="login-left">
            <div class="biometric-circle">
                <div class="scanner-line"></div>
                <p style="color: var(--accent-blue);">NEW<br>IDENTITY</p>
            </div>
        </section>

        <section class="login-right">
            <h2>Crear Identidad</h2>
            <p class="subtitle">Registra un nuevo nodo en la red AstroCore.</p>

            <?php if (!empty($flash)): ?>
                <div class="flash-message flash-<?= $flash['type'] ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?route=procesar-registro" method="POST">
                <div class="form-group">
                    <label for="reg-email">Nuevo Identity Link:</label>
                    <input type="email" id="reg-email" name="email" required placeholder="operador@astrocore.io">
                </div>
                <div class="form-group">
                    <label for="reg-pass">Asignar Access Key:</label>
                    <input type="password" id="reg-pass" name="password" required placeholder="Mínimo 8 caracteres">
                    <small class="password-hint">Requiere al menos una mayúscula, una minúscula, un número y un símbolo (@$!%*?&#).</small>
                </div>
                <button type="submit" class="btn-submit">CREAR NUEVA IDENTIDAD</button>
            </form>

            <div class="form-footer">
                <p>¿Ya posees credenciales? <a href="index.php?route=login">Volver al Enlace</a></p>
            </div>
        </section>
    </main>
