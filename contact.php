<?php
$pageTitle = 'Contact Us | GO Solutions';
$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim(strip_tags($_POST['name'] ?? ''));
  $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
  $phone = trim(strip_tags($_POST['phone'] ?? ''));
  $city = trim(strip_tags($_POST['city'] ?? ''));
  $requirement = trim(strip_tags($_POST['requirement'] ?? ''));
  $message = trim(strip_tags($_POST['message'] ?? ''));
  $honeypot = trim($_POST['website'] ?? '');
  if ($honeypot !== '') {
    $success = true;
  } elseif ($name === '' || !$email || $phone === '' || $requirement === '') {
    $error = 'Please complete all required fields with a valid email address.';
  } else {
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nCity: $city\nRequirement: $requirement\nMessage: $message";
    $headers = "From: website@gosolutions.co.in\r\nReply-To: $email";
    $success = @mail('info@gosolutions.co.in', 'Website Enquiry - GO Solutions', $body, $headers);
    if (!$success) $error = 'Your hosting mail service is not configured. Please contact us directly by phone or email.';
  }
}
include 'header.php'; ?>


<!-- GO SOLUTIONS BREADCRUMB SECTION START -->
<section class="gws-breadcrumb-section">

  <div class="gws-breadcrumb-overlay"></div>

  <div class="gws-breadcrumb-container">

    <div class="gws-breadcrumb-content">

      <span class="gws-breadcrumb-kicker">
        GROWTH OPPORTUNITIES SOLUTIONS
      </span>

      <h1>Contact <em>Us</em></h1>

      <p>
        Discover our expertise, innovation and commitment
        to industrial excellence.
      </p>

      <nav class="gws-breadcrumb-nav" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span class="gws-breadcrumb-separator">›</span>
        <span aria-current="page">Contact Us</span>
      </nav>

    </div>

    <div class="gws-breadcrumb-decoration">
      <div class="gws-breadcrumb-circle"></div>
      <span>GO</span>
    </div>

  </div>

</section>


<!-- GO SOLUTIONS CONTACT DETAILS START -->
<section class="gws-contact-info-section">

  <div class="gws-contact-info-container">

    <div class="gws-contact-info-heading">
      <span class="gws-contact-info-kicker">
        <span></span> GET IN TOUCH
      </span>

      <h2>
        Let's Build Something
        <em>Great Together.</em>
      </h2>

      <p>
        Connect with our team for product information,
        technical assistance and business enquiries.
      </p>
    </div>

    <div class="gws-contact-info-grid">

      <!-- ADDRESS CARD -->
      <article class="gws-contact-info-card">
        <div class="gws-contact-info-icon gws-address-icon">
          <svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" />
          </svg>
        </div>

        <span class="gws-contact-info-label">OUR LOCATION</span>

        <h3>Branch Office</h3>

        <p>
          SD 488, Shastri Nagar, Ghaziabad,
          Uttar Pradesh, India
        </p>

        <a class="gws-contact-info-link"
          href="https://www.google.com/maps/search/?api=1&query=SD+488+Shastri+Nagar+Ghaziabad+Uttar+Pradesh+India"
          target="_blank" rel="noopener">
          Get Directions <span>↗</span>
        </a>

        <div class="gws-contact-info-number">01</div>
      </article>

      <!-- PHONE CARD -->
      <article class="gws-contact-info-card">
        <div class="gws-contact-info-icon gws-phone-icon">
          <svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                        19.79 19.79 0 0 1-8.63-3.07
                        19.5 19.5 0 0 1-6-6
                        19.79 19.79 0 0 1-3.07-8.67
                        A2 2 0 0 1 4.11 2h3
                        a2 2 0 0 1 2 1.72
                        c.12.96.36 1.9.7 2.8
                        a2 2 0 0 1-.45 2.11L8.09 9.91
                        a16 16 0 0 0 6 6l1.27-1.27
                        a2 2 0 0 1 2.11-.45
                        c.9.34 1.84.58 2.8.7
                        A2 2 0 0 1 22 16.92Z" />
          </svg>
        </div>

        <span class="gws-contact-info-label">TALK TO OUR TEAM</span>

        <h3>Call Us</h3>

        <p>
          <a href="tel:+919997200020">+91 99972 00020</a>
          <a href="tel:+911204994822">+91 120-4994822</a>
        </p>

        <a class="gws-contact-info-link"
          href="tel:+919997200020">
          Call Now <span>↗</span>
        </a>

        <div class="gws-contact-info-number">02</div>
      </article>

      <!-- EMAIL CARD -->
      <article class="gws-contact-info-card">
        <div class="gws-contact-info-icon gws-email-icon">
          <svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="m22 7-10 7L2 7" />
          </svg>
        </div>

        <span class="gws-contact-info-label">EMAIL SUPPORT</span>

        <h3>Email Us</h3>

        <p>
          <a href="mailto:info@gosolutions.co.in">
            info@gosolutions.co.in
          </a>
        </p>

        <a class="gws-contact-info-link"
          href="mailto:info@gosolutions.co.in">
          Send Email <span>↗</span>
        </a>

        <div class="gws-contact-info-number">03</div>
      </article>

    </div>

  </div>

</section>
<!-- GO SOLUTIONS CONTACT DETAILS END -->



<!-- GO SOLUTIONS BREADCRUMB SECTION END -->

<!-- <section class="page-hero">
  <div class="container">
    <div class="section-kicker">CONTACT US</div>
    <h1>Let's start a<br><em>conversation.</em></h1>
    <p>Tell us about your requirement. Our team will be happy to connect.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> / Contact Us</div>
  </div>
</section> -->
<section class="enquiry-section section-pad" id="enquiry">
  <div class="container enquiry-grid">
    <div class="enquiry-form-wrap">
      <div class="section-kicker">GET IN TOUCH</div>
      <h2>How can we<br><em>help you?</em></h2><?php if ($success): ?><div class="form-alert success">Thank you. Your enquiry has been submitted.</div><?php elseif ($error !== ''): ?><div class="form-alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <form class="enquiry-form" action="contact.php#enquiry" method="post">
        <div class="honeypot"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-row"><label>Your Name<input type="text" name="name" placeholder="Enter your name" required></label><label>Email Address<input type="email" name="email" placeholder="Enter your email" required></label></div>
        <div class="form-row"><label>Phone Number<input type="tel" name="phone" placeholder="Enter phone number" required></label><label>City<input type="text" name="city" placeholder="Your city"></label></div><label>Product / Requirement<select name="requirement" required>
            <option value="">Select your requirement</option>
            <option>Pneumatic Machine Equipment</option>
            <option>Food Processing Machines</option>
            <option>PET Bottle Making Machines</option>
            <option>uPVC & Aluminium Equipment</option>
            <option>Other Enquiry</option>
          </select></label><label>Message<textarea name="message" rows="4" placeholder="Tell us about your requirement"></textarea></label><button class="btn btn-orange" type="submit">Send Enquiry ↗</button>
      </form>
    </div>
    <div class="enquiry-visual"><img src="assets/images/services/business.jpg" alt="Industrial engineering professional"></div>
  </div>
</section>
<!-- <section class="contact-details section-pad">
  <div class="container contact-detail-grid">
    <article><span>⌖</span>
      <h3>Branch Office</h3>
      <p>SD 488, Shastri Nagar, Ghaziabad, Uttar Pradesh, India</p>
    </article>
    <article><span>☎</span>
      <h3>Call Us</h3>
      <p><a href="tel:+919997200020">+91 99972 00020</a><br><a href="tel:+911204994822">+91 120-4994822</a></p>
    </article>
    <article><span>✉</span>
      <h3>Email Us</h3>
      <p><a href="mailto:info@gosolutions.co.in">info@gosolutions.co.in</a></p>
    </article>
  </div>
</section> -->


<div class="contact-map">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14002.756844436015!2d77.44042955541991!3d28.669023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cf100189491d3%3A0x92e412a1aca4f559!2sShastri%20nagar%20ghaziabad!5e0!3m2!1sen!2sin!4v1797317078707!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
</div>

<?php include 'footer.php'; ?>