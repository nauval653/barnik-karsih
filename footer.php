    <footer class="mt-5 pt-3 text-center text-muted border-top fw-bold">
        <small>&copy; 2026 Created By Nauval Kurniadi@.</small>
    </footer>
</div> <!-- End Main Content -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Theme (Siang / Malam)
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        const icon = document.getElementById('themeIcon');
        const text = document.getElementById('themeText');
        if(theme === 'dark') {
            icon.className = 'fa-solid fa-moon text-warning me-1';
            text.innerText = 'Malam';
        } else {
            icon.className = 'fa-solid fa-sun text-warning me-1';
            text.innerText = 'Siang';
        }
        localStorage.setItem('theme', theme);
    }

    function toggleTheme() {
        const current = localStorage.getItem('theme') || 'light';
        const next = current === 'light' ? 'dark' : 'light';
        applyTheme(next);
    }

    // Load Saved Theme
    (function() {
        const saved = localStorage.getItem('theme') || 'light';
        applyTheme(saved);
    })();
</script>
</body>
</html>
