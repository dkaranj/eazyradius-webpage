<?php
require __DIR__ . '/includes/functions.php';
session_start(); // must run before any output so the form token can be saved

$sent  = isset($_GET['sent']);
$error = '';
$input = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$old = [
    'name'     => field($input, 'name', 120),
    'email'    => field($input, 'email', 190),
    'phone'    => field($input, 'phone', 40),
    'service'  => field($input, 'service', 120),
    'location' => field($input, 'location', 190),
    'message'  => field($input, 'message', 5000),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'This form expired. Check your details and send it again.';
    } elseif (!empty($_POST['website'])) {
        header('Location: index.php?sent=1#contact'); exit; // spam trap: pretend it worked
    } elseif ($old['name'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL) || $old['message'] === '') {
        $error = 'Enter your name, a valid email address and a message.';
    } else {
        try {
            db()->prepare('INSERT INTO enquiries (name,email,phone,service,location,message) VALUES (?,?,?,?,?,?)')
                ->execute(array_values($old));
            header('Location: index.php?sent=1#contact'); exit;
        } catch (Throwable $ex) {
            error_log('Eazycom enquiry error: ' . $ex->getMessage());
            $error = 'Your enquiry was not sent. Please call, email or WhatsApp us instead.';
        }
    }
}
$token = csrf_token();
$partnerUrl = cfg('partner_url');
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-text">
    <div class="hero-inner">
      <h1>Internet that keeps home and business connected</h1>
      <p>Eazycom Services provides internet, deploys fibre and network cabling, installs CCTV and security systems, and delivers IT, cloud and cyber security services.</p>
      <div class="actions"><a class="btn" href="#coverage">Check your area</a><a class="btn btn-line" href="#services">See our services</a></div>
    </div>
  </div>
  <div class="hero-photo"><img src="assets/hero.jpg" width="1672" height="941" alt="A woman working on a laptop on a balcony overlooking the Nairobi skyline"></div>
</section>

<section class="section" id="services">
  <div class="wrap">
    <div class="head"><h2>What we do</h2><p>Internet, cabling, network equipment, security systems and IT services. Choose a service to ask us about it.</p></div>
    <nav class="group-nav" aria-label="Service groups">
      <?php foreach (service_groups() as $group): ?>
      <a href="#group-<?= e($group['image']) ?>"><?= e($group['name']) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php foreach (service_groups() as $group): ?>
    <div class="services-grid" id="group-<?= e($group['image']) ?>">
      <div class="services-head">
        <h3><?= e($group['name']) ?></h3><p><?= e($group['intro']) ?></p>
        <?php $src = service_image($group['image']); ?>
        <img src="<?= e($src) ?>" alt="<?= e(str_ends_with($src, '.svg') ? $group['alt'] : $group['name']) ?>" width="640" height="480" loading="lazy">
      </div>
      <ul class="cores">
        <?php $i = 0; foreach ($group['items'] as $title => $desc): ?>
        <li style="--core:<?= e(core_colour($i++)) ?>">
          <a href="#contact" data-service="<?= e($title) ?>">
            <h4><?= e($title) ?></h4>
            <p><?= e($desc) ?></p>
            <span class="ask">Enquire</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section tinted" id="plans">
  <div class="wrap">
    <div class="head"><h2>Internet plans</h2><p>Tell us how you use the internet and where you are. We will confirm the speeds and prices available to you.</p></div>
    <div class="plans">
      <?php foreach (packages() as $p): ?>
      <article>
        <h3><?= e($p['name']) ?></h3>
        <p><?= e($p['for']) ?></p>
        <a class="btn btn-outline" href="#contact" data-service="<?= e($p['name']) ?>">Ask for pricing</a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="coverage" id="coverage">
  <div class="wrap coverage-grid">
    <div><h2>Are we available near you?</h2><p>Send us your estate, town or nearest landmark and our team will check.</p></div>
    <form action="index.php#contact" method="get" id="coverage-form">
      <input type="hidden" name="service" value="Coverage check">
      <label for="area">Your location</label>
      <div class="inline"><input id="area" name="location" maxlength="190" required placeholder="Estate, town or landmark"><button class="btn btn-dark" type="submit">Check my area</button></div>
    </form>
  </div>
</section>

<section class="section partner" id="partner">
  <div class="wrap">
    <div class="head"><h2>Our partner</h2><p>Eazycom Services partners with EazyRadius, a billing system.</p></div>
    <div class="link-diagram">
      <div class="node"><strong>Eazycom Services</strong><span>Internet and ICT services</span></div>
      <div class="fibre" aria-hidden="true"></div>
      <?php if ($partnerUrl !== ''): ?><a class="node" href="<?= e($partnerUrl) ?>" target="_blank" rel="noopener"><?php else: ?><div class="node"><?php endif; ?>
        <strong>EazyRadius</strong><span>Billing system partner</span>
      <?= $partnerUrl !== '' ? '</a>' : '</div>' ?>

    </div>
  </div>
</section>

<section class="section tinted" id="about">
  <div class="wrap about-grid">
    <h2>About Eazycom Services</h2>
    <div>
      <p class="lead">We bring internet connectivity and practical ICT services together under one team.</p>
      <p>Whether you are connecting a home, running an office or expanding a network, we focus on dependable solutions, clear communication and support you can reach.</p>
    </div>
  </div>
</section>

<section class="section" id="contact">
  <div class="wrap contact-grid">
    <div>
      <h2>Talk to us</h2>
      <p>Ask about internet plans, coverage, installation, network support or any of our services.</p>
      <dl>
        <dt>Phone</dt><dd><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', cfg('phone'))) ?>"><?= e(cfg('phone')) ?></a></dd>
        <dt>Email</dt><dd><a href="mailto:<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></a></dd>
        <dt>Location</dt><dd><?= e(cfg('address','Kenya')) ?></dd>
      </dl>
    </div>
    <div class="form-card">
      <?php if ($sent): ?><div class="alert success" role="status">Enquiry sent. We will get back to you.</div><?php endif; ?>
      <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="index.php#contact">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="row">
          <label>Your name<input name="name" required maxlength="120" autocomplete="name" value="<?= e($old['name']) ?>"></label>
          <label>Email address<input name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($old['email']) ?>"></label>
        </div>
        <div class="row">
          <label>Phone number<input name="phone" type="tel" maxlength="40" autocomplete="tel" value="<?= e($old['phone']) ?>"></label>
          <label>I am interested in<select name="service"><option value="">Choose one</option>
            <?php foreach (enquiry_topics() as $group => $topics): ?><optgroup label="<?= e($group) ?>">
              <?php foreach ($topics as $t): ?><option<?= $old['service'] === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
            </optgroup><?php endforeach; ?>
          </select></label>
        </div>
        <label>Your location<input name="location" maxlength="190" value="<?= e($old['location']) ?>"></label>
        <label>Message<textarea name="message" required rows="4" maxlength="5000"><?= e($old['message']) ?></textarea></label>
        <button class="btn btn-full" type="submit">Send enquiry</button>
        <p class="note">We use your details only to reply to this enquiry.</p>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
