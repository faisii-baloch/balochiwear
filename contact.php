<?php
session_start();
require_once 'includes/config.php';

$formData = [
  'full_name' => '',
  'email' => '',
  'phone' => '',
  'subject' => '',
  'message' => ''
];
$successMessage = '';
$errorMessage = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    $errorMessage = 'Invalid security token. Please try again.';
  } else {
    $formData['full_name'] = trim($_POST['full_name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['phone'] = trim($_POST['phone'] ?? '');
    $formData['subject'] = trim($_POST['subject'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');

    if ($formData['full_name'] === '') {
      $errors[] = 'Please enter your full name.';
    }

    if ($formData['email'] === '' || filter_var($formData['email'], FILTER_VALIDATE_EMAIL) === false) {
      $errors[] = 'Please enter a valid email address.';
    }

    if ($formData['phone'] === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $formData['phone'])) {
      $errors[] = 'Please enter a valid phone number.';
    }

    if ($formData['subject'] === '') {
      $errors[] = 'Please enter a subject.';
    }

    if (strlen($formData['message']) < 10) {
      $errors[] = 'Please provide a message with at least 10 characters.';
    }

    if (empty($errors)) {
      $contactsTableExists = false;
      $checkContacts = $conn->query("SHOW TABLES LIKE 'contacts'");
      if ($checkContacts && $checkContacts->num_rows > 0) {
        $contactsTableExists = true;
      }

      if (!$contactsTableExists) {
        $errorMessage = 'The contact form is unavailable right now. Please try again later.';
      } else {
        $stmt = $conn->prepare('INSERT INTO contacts (full_name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, "new")');
        if ($stmt) {
          $stmt->bind_param('sssss', $formData['full_name'], $formData['email'], $formData['phone'], $formData['subject'], $formData['message']);

          if ($stmt->execute()) {
            $successMessage = 'Thank you! Your message has been sent successfully.';
            $formData = ['full_name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
          } else {
            $errorMessage = 'Unable to send your message right now. Please try again later.';
          }

          $stmt->close();
        } else {
          $errorMessage = 'Unable to send your message right now. Please try again later.';
        }
      }
    } else {
      $errorMessage = 'Please fix the highlighted issues and try again.';
    }
  }
}

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="section">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <span class="eyebrow">Contact Us</span>
      <h2 class="section-title">Let’s create your next signature look</h2>
      <p class="text-muted-custom mx-auto" style="max-width:700px;">We are here to assist with consultations, custom orders, and luxury styling for every important occasion.</p>
    </div>

    <div class="row g-5">
      <div class="col-lg-5 reveal">
        <div class="card-elegant h-100">
          <h4 class="h5">Get In Touch</h4>
          <p class="text-muted-custom">Reach out for appointments, inquiries, or personalized support.</p>
          <ul class="list-unstyled mt-4">
            <li class="mb-3"><i class="fa-solid fa-location-dot me-2 text-primary"></i><?php echo htmlspecialchars($siteAddress); ?></li>
            <li class="mb-3"><i class="fa-solid fa-envelope me-2 text-primary"></i><?php echo htmlspecialchars($siteEmail); ?></li>
            <li class="mb-3"><i class="fa-solid fa-phone me-2 text-primary"></i><?php echo htmlspecialchars($sitePhone); ?></li>
          </ul>

          <h5 class="mt-4">Business Hours</h5>
          <p class="text-muted-custom mb-1"><strong>Mon - Sat:</strong> 9:00 AM - 8:00 PM</p>
          <p class="text-muted-custom mb-3"><strong>Sunday:</strong> Closed</p>

          <h5>Follow Us</h5>
          <div class="d-flex gap-3 fs-5">
            <a href="#" class="text-primary"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#" class="text-primary"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" class="text-primary"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" class="text-primary"><i class="fa-brands fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-7 reveal">
        <div class="card-elegant">
          <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($successMessage); ?></div>
          <?php endif; ?>

          <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger" role="alert">
              <?php echo htmlspecialchars($errorMessage); ?>
              <?php if (!empty($errors)): ?>
                <ul class="mb-0 mt-2">
                  <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <form id="contactForm" method="post" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Your name" value="<?php echo htmlspecialchars($formData['full_name']); ?>" required maxlength="100">
                <div class="invalid-feedback">Please enter your full name.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?php echo htmlspecialchars($formData['email']); ?>" required maxlength="100">
                <div class="invalid-feedback">Please enter a valid email.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-control" placeholder="+92 300 1234567" value="<?php echo htmlspecialchars($formData['phone']); ?>" required maxlength="20">
                <div class="invalid-feedback">Please enter a valid phone number.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="How can we help?" value="<?php echo htmlspecialchars($formData['subject']); ?>" required maxlength="150">
                <div class="invalid-feedback">Please provide a subject.</div>
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your project or occasion" required maxlength="1000"><?php echo htmlspecialchars($formData['message']); ?></textarea>
                <div class="invalid-feedback">Please enter your message.</div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary-orange">Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section bg-soft">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
          <iframe src="https://www.google.com/maps?q=Kalat%20Pakistan&z=13&output=embed" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <span class="eyebrow">FAQ</span>
        <h2 class="section-title">Frequently asked questions</h2>
        <div class="accordion" id="faqAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">Do you offer custom tailoring?</button>
            </h2>
            <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted-custom">Yes, we specialize in custom fit and personalized styling for a wide range of occasions.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">Can you ship internationally?</button>
            </h2>
            <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted-custom">Absolutely. We support worldwide shipping with secure delivery and tracking.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">Do you provide bridal services?</button>
            </h2>
            <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted-custom">Yes, our bridal and luxury collection is designed for unforgettable events and special celebrations.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('contactForm');
  if (!form) return;

  form.addEventListener('submit', function (event) {
    const phone = form.querySelector('input[name="phone"]');
    if (phone && !/^[0-9+\-\s()]{7,20}$/.test(phone.value.trim())) {
      phone.setCustomValidity('Please enter a valid phone number.');
      event.preventDefault();
      event.stopPropagation();
    } else if (phone) {
      phone.setCustomValidity('');
    }

    if (!form.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }

    form.classList.add('was-validated');
  });
});
</script>
