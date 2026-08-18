<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">

      <div>
        <h2 class="footer-heading">Services</h2>
        <a href="<?= e(site_url('website-care.php')); ?>">Website Care</a>
        <a href="<?= e(site_url('services.php#managed-it')); ?>">Managed IT</a>
        <a href="<?= e(site_url('services.php#backup')); ?>">Backup &amp; Recovery</a>
        <a href="<?= e(site_url('services.php#cybersecurity')); ?>">Cybersecurity</a>
      </div>

      <div>
        <h2 class="footer-heading">Company</h2>
        <a href="<?= e(site_url('about.php')); ?>">About</a>
        <a href="<?= e(site_url('contact.php')); ?>">Contact</a>
        <a href="<?= e(site_url('index.php#faq')); ?>">Website Care FAQ</a>
        <a href="<?= e(site_url('privacy.php')); ?>">Privacy</a>
      </div>

	  <div>
        <h2 class="footer-heading">Agreements</h2>
        <a href="<?= e(site_url('documents/Master_Service_Agreement.pdf')); ?>">Master Service Agreement</a>
        <a href="<?= e(site_url('documents/Schedule_D_Web_Service.pdf')); ?>">Hosting and Web Service Agreement</a>
        <a href="<?= e(site_url('documents/Questionnaire_Web_Site.pdf')); ?>">Website Questionnaire</a>
      </div>

	  <div>
        <img src="<?= e(asset_url('images/paradise-technologies-logo.png')); ?>" alt="<?= e(SITE_NAME); ?>" class="footer-logo">
	 </div>
	 <div>
        <p>Managed technology, website, networking and business support delivered with responsive, professional care.</p>
      </div>
	  <div>
	   <p>
          <a href="tel:<?= e(SITE_PHONE_LINK); ?>"><?= e(SITE_PHONE_DISPLAY); ?></a><br>
          <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a>
        </p>
      </div>

    </div>

    <div class="copyright">
      Copyright &copy; <?= date('Y'); ?> <?= e(SITE_NAME); ?> All rights reserved.
    </div>
  </div>
</footer>

<script src="<?= e(asset_url('js/site.js')); ?>" defer></script>
</body>
</html>
