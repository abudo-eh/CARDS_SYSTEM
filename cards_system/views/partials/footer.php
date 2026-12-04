<?php if (currentUser() !== null): ?>
            </main>
        </div>
    </div>
<?php else: ?>
    </main>
<?php endif; ?>
<dialog id="action-confirm-dialog" class="purchase-confirm-dialog" aria-labelledby="action-confirm-title" aria-describedby="action-confirm-message">
    <div class="purchase-confirm-card">
        <span class="action-warning-icon" aria-hidden="true">!</span>
        <span class="purchase-confirm-eyebrow">PLEASE CONFIRM</span>
        <h2 id="action-confirm-title">Review this action</h2>
        <p id="action-confirm-message"></p>
        <div class="purchase-confirm-actions">
    <button class="button secondary" type="button" data-action-cancel>Cancel</button>
    <button class="button danger" type="button" data-action-continue>Continue</button>
        </div>
    </div>
</dialog>
<script src="<?= h(appUrl('assets/js/purchase-confirmation.js')) ?>" defer></script>
<script src="<?= h(appUrl('assets/js/action-confirmation.js')) ?>" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const root = document.documentElement;
        const buttons = document.querySelectorAll('[data-theme-toggle]');
        const updateThemeControls = () => {
            const dark = root.classList.contains('theme-dark');
            buttons.forEach((button) => {
                button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
                button.setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
                const label = button.querySelector('[data-theme-label]');
                if (label) label.textContent = dark ? 'Light' : 'Dark';
                const icon = button.querySelector('[aria-hidden]');
                if (icon) icon.textContent = dark ? '☼' : '☾';
            });
        };
        buttons.forEach((button) => button.addEventListener('click', () => {
            const dark = !root.classList.contains('theme-dark');
            root.classList.toggle('theme-dark', dark);
            root.classList.toggle('theme-light', !dark);
            localStorage.setItem('hsn-theme', dark ? 'dark' : 'light');
            updateThemeControls();
        }));
        updateThemeControls();
    });
</script>
</body>
</html>
