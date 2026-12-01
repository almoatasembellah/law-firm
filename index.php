<?php
/**
 * Public home page. Client logos and the numbers band come from the database
 * (managed at /admin). If the database is unavailable, built-in defaults are shown.
 */
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$clients = [
    ['name' => 'Egyptian Equestrian Federation', 'image' => 'assets/img/clients/elaosboa01268 (1).jpg'],
    ['name' => 'Egyptian Handball Federation', 'image' => 'assets/img/clients/egyptian-handball-federation.jpg'],
    ['name' => 'Egyptian Football Association — Cairo Branch', 'image' => 'assets/img/clients/efa-cairo-branch.jpg'],
    ['name' => 'Aviation Club', 'image' => 'assets/img/clients/aviation-club.jpg'],
    ['name' => 'FedEx', 'image' => 'assets/img/clients/fedex.png'],
    ['name' => 'Nas', 'image' => 'assets/img/clients/NIS.jpeg.jpg'],
];
$stats = [
    ['label' => 'Clients', 'value' => 2257, 'suffix' => '+'],
    ['label' => 'Cases', 'value' => 896, 'suffix' => '+'],
    ['label' => 'Hours of support', 'value' => 39832, 'suffix' => ''],
    ['label' => 'Team members', 'value' => 16, 'suffix' => ''],
];
try {
    $clients = Client::visible();
    $stats = Stat::all();
} catch (Throwable $e) {
    error_log('Home page: using default content, database error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Al Mahfouz Law Firm | Litigation, Arbitration &amp; Corporate Law in Egypt</title>
  <meta name="description" content="Al Mahfouz Law Firm, established in 1990 in Cairo, provides expert counsel in litigation, commercial and sports arbitration, corporate law, contracts and more.">
  <meta name="keywords" content="law firm Egypt, Cairo lawyer, arbitration, sports arbitration, CAS, litigation, FIDIC contracts, corporate law">
  <meta name="theme-color" content="#091057">
<?php
  // Link previews (WhatsApp, Facebook, LinkedIn, X). Crawlers don't run JavaScript,
  // so these tags must be in the HTML the server sends. To change the share image,
  // replace assets/img/og-image.jpg (1200x630 JPEG, under 300 KB); ?v= updates itself.
  $siteUrl = rtrim((string) config('site_url', 'https://almahfouzlawfirm.com'), '/');
  $ogFile = ROOT_DIR . '/assets/img/og-image.jpg';
  $ogImage = $siteUrl . '/assets/img/og-image.jpg?v=' . (is_file($ogFile) ? filemtime($ogFile) : 1);
  $ogTitle = 'Al Mahfouz Law Firm | Litigation, Arbitration & Corporate Law in Egypt';
  $ogDesc = 'Al Mahfouz Law Firm, established in 1990 in Cairo, provides expert counsel in litigation, commercial and sports arbitration, corporate law, contracts and more.';
?>
  <link rel="canonical" href="<?= e($siteUrl) ?>/">

  <!-- Open Graph / link previews -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Al Mahfouz Law Firm">
  <meta property="og:locale" content="en_US">
  <meta property="og:url" content="<?= e($siteUrl) ?>/">
  <meta property="og:title" content="<?= e($ogTitle) ?>">
  <meta property="og:description" content="<?= e($ogDesc) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:image:secure_url" content="<?= e($ogImage) ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Al Mahfouz Law Firm: litigation, arbitration and corporate law, Cairo, Egypt">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($ogTitle) ?>">
  <meta name="twitter:description" content="<?= e($ogDesc) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">
  <meta name="twitter:image:alt" content="Al Mahfouz Law Firm: litigation, arbitration and corporate law, Cairo, Egypt">

  <!-- Favicons -->
  <link href="assets/img/icon-32.png" rel="icon" type="image/png" sizes="32x32">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon" sizes="180x180">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Site CSS -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header class="site-header" id="header">
    <div class="container">
      <a href="#hero" class="brand" aria-label="Al Mahfouz Law Firm — home">
        <img src="assets/img/logo-mark-light.png" class="brand-mark-light" alt="">
        <img src="assets/img/logo-mark.png" class="brand-mark-dark" alt="">
        <span class="brand-text">
          <span class="brand-name">Al Mahfouz</span>
          <span class="brand-sub">Law Firm · Est. 1990</span>
        </span>
      </a>

      <nav class="nav" id="navmenu" aria-label="Main">
        <ul>
          <li><a href="#about">The Firm</a></li>
          <li><a href="#services">Practice Areas</a></li>
          <li><a href="#founder">Founder</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <a href="#contact" class="btn-lux">Book a Consultation</a>
      </nav>

      <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="navmenu">
        <i class="bi bi-list"></i>
      </button>
    </div>
  </header>

  <main id="main">

    <!-- ======= Hero ======= -->
    <section id="hero" class="hero">
      <img src="assets/img/cover2.jpeg" class="hero-bg" alt="">

      <div class="container">
        <span class="eyebrow" data-aos="fade-up">Established 1990 · Cairo, Egypt</span>
        <h1 data-aos="fade-up" data-aos-delay="100">The elite of the elite, <em>within your hands.</em></h1>
        <p class="hero-lead" data-aos="fade-up" data-aos-delay="200">
          Al Mahfouz Law Firm provides trusted counsel in litigation, arbitration and corporate law for
          individuals, companies and sports bodies in Egypt and abroad.
        </p>
        <div class="hero-actions" data-aos="fade-up" data-aos-delay="300">
          <a href="#contact" class="btn-lux">Book a Consultation <i class="bi bi-arrow-right"></i></a>
          <a href="#services" class="btn-lux btn-lux--ghost">Our Practice Areas</a>
        </div>
      </div>

      <div class="hero-meta">
        <div class="container">
          <span><b>35+</b> Years of practice</span>
          <span><b>CAS</b> Sports arbitration</span>
          <span><b>FIDIC</b> Construction contracts</span>
        </div>
      </div>
    </section>

    <!-- ======= Clients ======= -->
    <section id="clients" class="clients" aria-label="Clients">
      <div class="container" data-aos="fade-up">
        <p class="clients-label">Trusted by</p>
      </div>
      <div class="marquee" data-marquee data-aos="fade-up" data-aos-delay="100" tabindex="0" aria-label="Client logos, scroll sideways to see all">
        <ul class="marquee-track">
          <?php foreach ($clients as $c): ?>
            <li><img src="<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>" title="<?= e($c['name']) ?>" decoding="async" draggable="false"></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- ======= About ======= -->
    <section id="about" class="section about">
      <div class="container">
        <div class="row gy-5 align-items-center">

          <div class="col-lg-6" data-aos="fade-up">
            <span class="eyebrow">About the Firm</span>
            <h2>Three decades of counsel, built on trust.</h2>
            <p class="lead-text">
              Established in 1990, Al Mahfouz is a professional law firm providing expert legal advice and
              representation to individuals, companies and organisations.
            </p>
            <p>
              Over the years our team has built significant experience and a solid reputation across a wide range
              of disciplines. Our long-term approach lets us anticipate our clients' needs and deliver solutions
              that are innovative, distinctive and sustainable.
            </p>
            <ul class="practice-tags" aria-label="Areas of experience">
              <li>Criminal &amp; civil litigation</li>
              <li>Commercial arbitration</li>
              <li>Sports arbitration &amp; CAS</li>
              <li>FIDIC contracts</li>
              <li>Corporate legal management</li>
              <li>Banking &amp; finance</li>
              <li>Real estate registration</li>
              <li>Trademark licensing</li>
              <li>Employment law</li>
              <li>Intellectual property</li>
              <li>Competition &amp; antitrust</li>
              <li>Nationality &amp; residency</li>
              <li>Representation of foreign companies</li>
            </ul>
          </div>

          <div class="col-lg-5 offset-lg-1" data-aos="fade-up" data-aos-delay="150">
            <div class="about-visual">
              <img src="assets/img/logo-mark.png" alt="Al Mahfouz Law Firm monogram">
              <div class="about-badge">
                <strong>1990</strong>
                <span>Year established</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======= Stats ======= -->
    <section id="stats" class="stats" aria-label="The firm in numbers">
      <div class="container">
        <div class="stats-grid" style="--cols: <?= max(1, count($stats)) ?>">
          <?php foreach ($stats as $i => $s): ?>
            <div class="stat" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
              <span class="stat-num"><span data-purecounter-start="0" data-purecounter-end="<?= (int)$s['value'] ?>" data-purecounter-duration="2" data-purecounter-separator="true" class="purecounter"><?= number_format((int)$s['value']) ?></span><?php if ($s['suffix'] !== ''): ?><sup><?= e($s['suffix']) ?></sup><?php endif; ?></span>
              <p><?= e($s['label']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======= Services ======= -->
    <section id="services" class="section section--ivory services">
      <div class="container">

        <div class="section-head center" data-aos="fade-up">
          <span class="eyebrow">Practice Areas</span>
          <h2>Counsel across every stage of the matter</h2>
          <p>From the courtroom to the boardroom, we advise and represent clients within the framework of Egyptian and international law.</p>
        </div>

        <div class="services-grid">

          <article class="service" data-aos="fade-up">
            <div class="service-top"><span class="service-icon"><i class="bi bi-bank"></i></span><span class="service-no">01</span></div>
            <h3>Litigation</h3>
            <p>Our experienced legal team represents clients in civil, criminal and commercial disputes, pursuing the best possible outcome through diligent preparation and strategic advocacy in court.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="50">
            <div class="service-top"><span class="service-icon"><i class="bi bi-chat-square-text"></i></span><span class="service-no">02</span></div>
            <h3>Legal Consultation</h3>
            <p>Expert advice on a wide range of issues within the framework of Egyptian law, with personalised guidance that helps clients navigate complex matters and make informed decisions.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="100">
            <div class="service-top"><span class="service-icon"><i class="bi bi-people"></i></span><span class="service-no">03</span></div>
            <h3>Arbitration</h3>
            <p>Efficient, confidential alternative dispute resolution outside the courtroom, led by Dr. Ahmed Mahfouz, who holds a professional doctorate in commercial arbitration, sports arbitration and the resolution of sports disputes.</p>
          </article>

          <article class="service" data-aos="fade-up">
            <div class="service-top"><span class="service-icon"><i class="bi bi-building"></i></span><span class="service-no">04</span></div>
            <h3>Corporate &amp; Investment Law</h3>
            <p>Comprehensive services for businesses, including company formation, compliance, mergers and acquisitions, and corporate governance, so operations run smoothly and lawfully.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="50">
            <div class="service-top"><span class="service-icon"><i class="bi bi-percent"></i></span><span class="service-no">05</span></div>
            <h3>Tax Services</h3>
            <p>Tax planning, compliance and dispute resolution that help minimise liabilities and ensure adherence to Egyptian tax laws and regulations.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="100">
            <div class="service-top"><span class="service-icon"><i class="bi bi-trophy"></i></span><span class="service-no">06</span></div>
            <h3>Anti-Doping</h3>
            <p>Specialised representation for athletes and sports organisations in anti-doping compliance, investigations and hearings, including proceedings before the Court of Arbitration for Sport (CAS).</p>
          </article>

          <article class="service" data-aos="fade-up">
            <div class="service-top"><span class="service-icon"><i class="bi bi-file-earmark-text"></i></span><span class="service-no">07</span></div>
            <h3>Contracts</h3>
            <p>We draft, review and negotiate all types of contracts, from employment agreements to complex commercial arrangements, ensuring they are sound and protect our clients' interests.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="50">
            <div class="service-top"><span class="service-icon"><i class="bi bi-house-door"></i></span><span class="service-no">08</span></div>
            <h3>Real Estate Registration</h3>
            <p>Legal services for real estate transactions, including property sales, leases, registration and development projects, ensuring every dealing is compliant and secure.</p>
          </article>

          <article class="service" data-aos="fade-up" data-aos-delay="100">
            <div class="service-top"><span class="service-icon"><i class="bi bi-passport"></i></span><span class="service-no">09</span></div>
            <h3>Nationality &amp; Residency</h3>
            <p>Assistance with naturalisation, dual citizenship applications, residency for foreigners, nationality disputes and acquiring Egyptian nationality.</p>
          </article>

          <article class="service" data-aos="fade-up">
            <div class="service-top"><span class="service-icon"><i class="bi bi-cone-striped"></i></span><span class="service-no">10</span></div>
            <h3>FIDIC Contracts</h3>
            <p>Expert advice on the drafting, negotiation and management of FIDIC (International Federation of Consulting Engineers) construction contracts, recognised worldwide.</p>
          </article>

          <div class="service service--cta" data-aos="fade-up" data-aos-delay="50">
            <h3>Not sure where your matter fits?</h3>
            <p>Tell us about your situation and we will direct you to the right counsel within the firm.</p>
            <a href="#contact" class="btn-lux">Request a Consultation <i class="bi bi-arrow-right"></i></a>
          </div>

        </div>
      </div>
    </section>

    <!-- ======= Founder ======= -->
    <section id="founder" class="section founder">
      <div class="container">
        <div class="founder-card">

          <div class="founder-photo" data-aos="fade-up">
            <img src="assets/img/team/ahmed mahfouz resized.jpg" alt="Portrait of Dr. Ahmed Mahfouz">
          </div>

          <div class="founder-body" data-aos="fade-up" data-aos-delay="150">
            <span class="eyebrow">The Founder</span>
            <h2>Dr. Ahmed Mahfouz</h2>
            <span class="founder-role">Founder &amp; Managing Partner</span>
            <p class="founder-quote">
              A doctorate in arbitration and investment disputes, and decades of experience representing elite
              clients across regional and international forums.
            </p>
            <ul class="credentials">
              <li><i class="bi bi-mortarboard"></i><span>Bachelor of Laws (LL.B.), Ain Shams University, July 1987</span></li>
              <li><i class="bi bi-award"></i><span>Doctorate in Arbitration and Investment Disputes</span></li>
              <li><i class="bi bi-globe2"></i><span>Two diplomas in international arbitration for regional and international disputes</span></li>
              <li><i class="bi bi-shield-check"></i><span>Diploma in international arbitration for intellectual property disputes</span></li>
              <li><i class="bi bi-trophy"></i><span>Diploma in sports marketing, Fédération Internationale de Football Association (FIFA)</span></li>
            </ul>
            <div class="founder-links">
              <a href="#contact" class="btn-lux btn-lux--navy">Speak with Dr. Mahfouz <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ======= Contact ======= -->
    <section id="contact" class="section section--ivory contact">
      <div class="container">

        <div class="section-head center" data-aos="fade-up">
          <span class="eyebrow">Contact</span>
          <h2>Let's discuss your matter</h2>
          <p>Reach out to ask a question, request a consultation or share feedback. We respond to every enquiry in confidence.</p>
        </div>

        <div class="contact-grid" data-aos="fade-up" data-aos-delay="100">

          <aside class="contact-info">
            <h3>Our Office</h3>
            <p>Visit us or get in touch by phone or email.</p>

            <div class="info-row">
              <i class="bi bi-geo-alt"></i>
              <div>
                <h4>Address</h4>
                <p>5 Ahmed Khashaba Street, Elhegaz Sq.<br>Elnozha, Cairo, Egypt</p>
              </div>
            </div>
            <div class="info-row">
              <i class="bi bi-telephone"></i>
              <div>
                <h4>Phone</h4>
                <a href="tel:+20226445742">02-26445742</a>
              </div>
            </div>
            <div class="info-row">
              <i class="bi bi-envelope"></i>
              <div>
                <h4>Email</h4>
                <a href="mailto:info@almahfouzlawfirm.com">info@almahfouzlawfirm.com</a>
              </div>
            </div>
            <div class="info-row">
              <i class="bi bi-clock"></i>
              <div>
                <h4>Office Hours</h4>
                <p>Saturday – Wednesday<br>9:00 AM – 10:00 PM</p>
              </div>
            </div>
          </aside>

          <div class="contact-form">
            <h3>Send us a message</h3>
            <p>Fields marked * are required.</p>

            <form id="contact-form" action="forms/contact.php" method="post">
              <div class="row g-4">
                <div class="col-md-6 field">
                  <label for="cf-name">Full name *</label>
                  <input type="text" id="cf-name" name="name" placeholder="Your name" autocomplete="name" maxlength="100" required>
                </div>
                <div class="col-md-6 field">
                  <label for="cf-email">Email *</label>
                  <input type="email" id="cf-email" name="email" placeholder="you@example.com" autocomplete="email" maxlength="150" required>
                </div>
                <div class="col-12 field">
                  <label for="cf-subject">Subject *</label>
                  <input type="text" id="cf-subject" name="subject" placeholder="How can we help?" maxlength="150" required>
                </div>
                <div class="col-12 field">
                  <label for="cf-message">Message *</label>
                  <textarea id="cf-message" name="message" rows="5" placeholder="Briefly describe your matter" maxlength="5000" required></textarea>
                </div>

                <!-- Honeypot: hidden from people, filled in by spam bots -->
                <div class="hp-field" aria-hidden="true">
                  <label for="cf-website">Leave this field empty</label>
                  <input type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="col-12 form-footer">
                  <p class="form-note">Your information is kept strictly confidential.</p>
                  <button type="submit" class="btn-lux btn-lux--navy">
                    <span class="btn-label">Send Message</span>
                    <i class="bi bi-send"></i><span class="spinner" aria-hidden="true"></span>
                  </button>
                </div>
              </div>

              <div class="form-status" id="form-status" role="status" aria-live="polite"></div>
            </form>
          </div>

        </div>
      </div>
    </section>

  </main>

  <!-- ======= Footer ======= -->
  <footer class="site-footer">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-5">
          <a href="#hero" class="brand">
            <img src="assets/img/logo-mark-light.png" alt="">
            <span class="brand-text">
              <span class="brand-name">Al Mahfouz</span>
              <span class="brand-sub">Law Firm · Est. 1990</span>
            </span>
          </a>
          <p>Trusted legal counsel in litigation, arbitration and corporate law since 1990.</p>
          <div class="footer-social">
            <a href="https://www.linkedin.com/in/al-mahfouz-law-firm-9a2684304/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <h4>The Firm</h4>
          <ul class="footer-links">
            <li><a href="#about">About</a></li>
            <li><a href="#services">Practice Areas</a></li>
            <li><a href="#founder">Founder</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-4">
          <h4>Get in Touch</h4>
          <ul class="footer-links">
            <li>5 Ahmed Khashaba St., Elnozha, Cairo</li>
            <li><a href="tel:+20226445742">02-26445742</a></li>
            <li><a href="mailto:info@almahfouzlawfirm.com">info@almahfouzlawfirm.com</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <span id="year">2026</span> Al Mahfouz Law Firm. All rights reserved.</span>
        <span>Developed by <a href="https://www.linkedin.com/in/almutasim-bellah/" target="_blank" rel="noopener noreferrer">Eng/ Al-Mutasim Bellah</a></span>
      </div>
    </div>
  </footer>

  <a href="#hero" class="to-top" id="to-top" aria-label="Back to top"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>

  <script src="assets/js/site.js"></script>
</body>

</html>
