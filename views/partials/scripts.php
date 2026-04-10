    <script src="<?= BASE_URL; ?>/public/mdb/js/mdb.min.js"></script>
    <script>
      (function () {
        var theme = localStorage.getItem('vacademy-theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
        if (document.body) {
          document.body.classList.remove('bg-light', 'bg-dark');
          document.body.classList.add(theme === 'dark' ? 'bg-dark' : 'bg-light');
        }
      }());

      document.addEventListener('click', function (event) {
        var target = event.target;
        if (!target.classList.contains('js-theme-toggle')) {
          return;
        }
        var current = document.documentElement.getAttribute('data-theme') || 'light';
        var next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        if (document.body) {
          document.body.classList.remove('bg-light', 'bg-dark');
          document.body.classList.add(next === 'dark' ? 'bg-dark' : 'bg-light');
        }
        localStorage.setItem('vacademy-theme', next);
      });
    </script>
  </body>
</html>
