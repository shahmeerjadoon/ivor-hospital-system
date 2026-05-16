        </main>
        <footer class="foot">
            <div>&copy; <?= date('Y') ?> <b>Ivor Paine Memorial Hospital</b> &middot; CS204 Database Systems Project</div>
            <div>Built with PHP &middot; SQL Server &middot; PDO_SQLSRV</div>
        </footer>
    </div>
</div>
<script>
(function() {
    const app = document.getElementById('app');
    const sb  = document.getElementById('sbToggle');
    const th  = document.getElementById('thToggle');
    const ic  = document.getElementById('thIcon');
    const mob = window.matchMedia('(max-width: 980px)');

    sb.addEventListener('click', () => {
        if (mob.matches) app.classList.toggle('show-sb');
        else app.classList.toggle('collapsed');
        try { localStorage.setItem('sbState', app.className); } catch (e) {}
    });

    const sun = '<path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/><circle cx="12" cy="12" r="4"/>';
    const moon = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';

    function setTheme(t) {
        document.documentElement.setAttribute('data-theme', t);
        ic.innerHTML = t === 'dark' ? moon : sun;
        try { localStorage.setItem('th', t); } catch (e) {}
    }

    th.addEventListener('click', () => {
        const cur = document.documentElement.getAttribute('data-theme');
        setTheme(cur === 'dark' ? 'light' : 'dark');
    });

    try {
        const st = localStorage.getItem('th');
        if (st) setTheme(st);
        const sbs = localStorage.getItem('sbState');
        if (sbs && !mob.matches) app.className = sbs.replace('show-sb', '').trim() || 'app';
    } catch (e) {}
})();
</script>
</body>
</html>
