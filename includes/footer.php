<footer class="footer mt-5">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-3 col-md-6">
        <a class="navbar-brand text-white d-inline-block mb-3" href="<?php echo $baseUrl; ?>/index.php">
          <i class="fa-solid fa-diamond me-2"></i><?php echo htmlspecialchars($siteName); ?>
        </a>
        <p class="mb-0">Premium Balochi-inspired fashion and luxury styling, designed with heritage and elegance in mind.</p>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="section-title text-white">Quick Links</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/index.php">Home</a></li>
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/about.php">About</a></li>
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/services.php">Services</a></li>
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/contact.php">Contact</a></li>
          <li><a href="<?php echo $baseUrl; ?>/admin/">Admin Login</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="section-title text-white">Services</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/services.php">Premium Clothing</a></li>
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/services.php">Tailoring</a></li>
          <li class="mb-2"><a href="<?php echo $baseUrl; ?>/services.php">Embroidery</a></li>
          <li><a href="<?php echo $baseUrl; ?>/services.php">Luxury Collections</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6">
        <h5 class="section-title text-white">Contact Details</h5>
        <p class="mb-2"><i class="fa-solid fa-envelope me-2"></i><?php echo htmlspecialchars($siteEmail); ?></p>
        <p class="mb-2"><i class="fa-solid fa-phone me-2"></i><?php echo htmlspecialchars($sitePhone); ?></p>
        <p class="mb-3"><i class="fa-solid fa-location-dot me-2"></i><?php echo htmlspecialchars($siteAddress); ?></p>

        <h6 class="text-white">Social Media</h6>
        <div class="d-flex gap-3 fs-5">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
        </div>
      </div>
    </div>

    <div class="mt-5 pt-4 border-top border-light border-opacity-10">
      <div class="row align-items-center g-3">
        <div class="col-md-7">
          <small>© <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</small>
        </div>
        <div class="col-md-5">
          <form class="d-flex gap-2 flex-wrap">
            <input type="email" class="form-control form-control-sm" placeholder="Email address">
            <button class="btn btn-primary-custom btn-sm" type="submit">Join</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo $baseUrl; ?>/assets/js/main.js"></script>
</body>
</html>
