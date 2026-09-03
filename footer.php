<?php
$theme_uri = get_template_directory_uri();
?>
<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">
      <!-- Brand -->
      <div>
        <div class="footer-brand-name">Nyayashree Legal</div>
        <div class="footer-brand-sub">Services &amp; Research Center</div>
        <p class="footer-brand-desc">A trusted Kathmandu-based law firm providing comprehensive legal services with
          integrity, professionalism, and research-driven excellence across Nepal.</p>
        <div class="footer-socials">
          <a href="#" class="footer-social" aria-label="Follow Nyayashree Legal on Facebook"><img
              src="<?php echo $theme_uri; ?>/assets/icons/facebook.png" alt="Facebook"></a>
          <a href="#" class="footer-social" aria-label="Follow Nyayashree Legal on LinkedIn"><img
              src="<?php echo $theme_uri; ?>/assets/icons/linkedin.png" alt="LinkedIn"></a>
        </div>
      </div>
      <!-- Quick Links -->
      <div class="footer-col">
        <h4>Quick Links</h4>
        <nav class="footer-links" aria-label="Footer navigation">
          <a href="#home">Home</a>
          <a href="#about">About Us</a>
          <a href="#services">Services</a>
          <a href="#attorneys">Attorneys</a>
          <a href="#publications">Publications</a>
          <a href="#contact">Contact</a>
        </nav>
      </div>
      <!-- Contact -->
      <div class="footer-col">
        <h4>Contact Info</h4>

        <address style="font-style:normal;">

          <div class="footer-contact-line">
            <span class="icon" aria-hidden="true">
              <img src="<?php echo $theme_uri; ?>/assets/icons/location.png" alt="Location" height="24" width="24">
            </span>

            <span>
              Kamaladi, Ghantaghar, Kathmandu, Nepal
            </span>
          </div>


          <div class="footer-contact-line">
            <span class="icon" aria-hidden="true">
              <img src="<?php echo $theme_uri; ?>/assets/icons/whatsapp.png" alt="WhatsApp" height="24" width="24">
            </span>

            <a href="https://wa.me/9779851103849" style="color:inherit;" target="_blank" rel="noopener noreferrer">
              +977 985-1103849
            </a>
          </div>


          <div class="footer-contact-line">
            <span class="icon" aria-hidden="true">
              <img src="<?php echo $theme_uri; ?>/assets/icons/email.png" alt="Email" height="24" width="24">
            </span>

            <a href="mailto:nyayashreelegalservice@gmail.com" style="color:inherit;">
              nyayashreelegalservice@gmail.com
            </a>
          </div>


          <div class="footer-contact-line">
            <span class="icon" aria-hidden="true">
              <img src="<?php echo $theme_uri; ?>/assets/icons/officehours.png" alt="Office Hours" height="24"
                width="24">
            </span>

            <span>
              Sun–Fri: 8:00 AM – 7:00 PM
            </span>
          </div>

        </address>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-copy">
        &copy; 2025 Nyayashree Legal Services and Research Center. Registered under Advocate C.No. 17717 M/S Pratima
        Karki. All rights reserved.
      </div>
    </div>
  </div>
</footer><!-- ============================================================
     FLOATING BUTTONS
     ============================================================ -->
<div class="float-btns" aria-label="Quick contact buttons">

  <!-- Call -->
  <a href="tel:+9779851103849" class="float-btn" id="float-btn-call" aria-label="Call Nyayashree Legal Services">
    <span class="float-icon-badge" aria-hidden="true">
      <img src="<?php echo $theme_uri; ?>/assets/icons/call.png" alt="">
    </span>
    <span class="float-label">Call Us</span>
  </a>

  <!-- WhatsApp -->
  <a href="https://wa.me/9779851103849" class="float-btn" id="float-btn-whatsapp" aria-label="WhatsApp Nyayashree Legal Services"
    target="_blank" rel="noopener noreferrer">
    <span class="float-icon-badge" aria-hidden="true">
      <img src="<?php echo $theme_uri; ?>/assets/icons/phone.png" alt="">
    </span>
    <span class="float-label">Chat with us</span>
  </a>

  <!-- Back to Top -->
  <button class="back-top" id="backTop" aria-label="Back to top of page">
    <img src="<?php echo $theme_uri; ?>/assets/icons/arrow.png" alt="Back to top">
  </button>

</div>


<?php wp_footer(); ?>

</body>

</html>