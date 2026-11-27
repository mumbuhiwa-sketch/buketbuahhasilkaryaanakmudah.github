<footer class="footer">
  <div class="brand compact">
    <span class="brand-mark">IA</span>
    <span><b>INSTITUT ASIA</b><small>PROGRAM STUDI TEKNIK INFORMATIKA</small></span>
  </div>
  <div>Smart Campus Navigation System · v1.2</div>
  <div class="footer-links">
    <a href="<?= e(url('/about.php#privasi')) ?>">Privasi</a>
    <a href="<?= e(url('/about.php#bantuan')) ?>">Bantuan</a>
    <span>© <?= date('Y') ?></span>
  </div>
</footer>
<script>
(function () {
  const toggle = document.getElementById('menuToggle');
  const nav = document.getElementById('mainNav');
  if (!toggle || !nav) return;
  toggle.addEventListener('click', function () {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();
</script>
</body>
</html>
