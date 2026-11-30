</main>
<footer class="footer">
  <div class="wrap footer-grid">
    <div><a class="brand brand-light" href="index.php"><img src="assets/favicon.svg" alt="" width="40" height="40"><span><strong>Eazycom</strong><small>Services</small></span></a>
      <p>Internet, cabling, security systems and IT services for homes, businesses and organisations.</p></div>
    <nav aria-label="Footer"><h2>Explore</h2><a href="#services">Services</a><a href="#plans">Plans</a><a href="#coverage">Coverage</a><a href="#partner">Our partner</a></nav>
    <div><h2>Contact</h2>
      <a href="tel:<?= e(preg_replace('/[^+0-9]/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a>
      <a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a>
      <p><?= e(cfg('address','Kenya')) ?></p></div>
  </div>
  <div class="wrap copyright">© <?= date('Y') ?> <?= e(cfg('site_name','Eazycom Services')) ?>. All rights reserved.</div>
</footer>
<a class="whatsapp" href="https://wa.me/<?= e(cfg('whatsapp')) ?>" target="_blank" rel="noopener">WhatsApp us</a>
<script src="assets/script.js"></script>
</body>
</html>
