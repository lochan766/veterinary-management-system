<?php
require "../config/db.php";
include "../includes/header.php";

$services = $conn->query("SELECT * FROM services ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$posts = $conn->query("SELECT * FROM posts ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

$todayDay = date('D');
$dayClass = match($todayDay){
  'Sun' => 'day-sun',
  'Mon' => 'day-mon',
  'Tue' => 'day-tue',
  'Wed' => 'day-wed',
  'Thu' => 'day-thu',
  'Fri' => 'day-fri',
  'Sat' => 'day-sat',
  default => 'day-mon'
};
?>

<!-- ✅ MODERN HERO -->
<section class="home-hero reveal">
  <div class="row g-4 align-items-center">
    <div class="col-lg-7">
      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="home-pill"><i class="bi bi-heart-pulse-fill"></i> Vet & Pet Care</span>
        <span class="badge badge-day <?php echo $dayClass; ?>">Today: <?php echo date('l'); ?></span>
      </div>

      <h1 class="display-6 fw-bold lh-sm mb-2">
        Healthy Pets, Strong Farms <span class="home-accent">Trusted Vet Support</span>
      </h1>

      <p class="text-muted mb-4">
        I’m <b>Shakshyam Shah</b> from Bajura, Nepal. <b>5+ years</b> in vet & pet care.
        Also running <b>Kathmandu Boiler Farm (4000+ birds)</b>.
      </p>

      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-theme btn-lg" href="appointment.php">
          <i class="bi bi-calendar2-check"></i> Book Appointment
        </a>
        <a class="btn btn-outline-dark btn-lg" href="#services">
          <i class="bi bi-grid-1x2"></i> View Services
        </a>
      </div>

      <div class="moving-line mt-4"></div>

      <div class="home-trust mt-3">
        <div class="home-trust-item">
          <i class="bi bi-shield-check"></i>
          <div>
            <div class="fw-bold">Safe Treatment</div>
            <div class="text-muted small">Clean & trusted care</div>
          </div>
        </div>

        <div class="home-trust-item">
          <i class="bi bi-activity"></i>
          <div>
            <div class="fw-bold">Quick Support</div>
            <div class="text-muted small">Fast appointment booking</div>
          </div>
        </div>

        <div class="home-trust-item">
          <i class="bi bi-capsule"></i>
          <div>
            <div class="fw-bold">Vaccination</div>
            <div class="text-muted small">Pet & farm prevention</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ✅ Right info panel -->
    <div class="col-lg-5 reveal">
      <div class="home-panel">
        <div class="home-panel-head">
          <div>
            <div class="fw-bold">Why Choose Me?</div>
            <div class="text-muted small">Highlights at a glance</div>
          </div>
          <div class="home-badge">
            <i class="bi bi-stars"></i>
          </div>
        </div>

        <div class="moving-line"></div>

        <div class="home-panel-list">
          <div class="home-panel-item">
            <div class="home-icon"><i class="bi bi-award"></i></div>
            <div>
              <div class="fw-bold">5+ Years Experience</div>
              <div class="text-muted small">Vet & pet care support</div>
            </div>
          </div>

          <div class="home-panel-item">
            <div class="home-icon"><i class="bi bi-house-heart"></i></div>
            <div>
              <div class="fw-bold">4000+ Farm Scale</div>
              <div class="text-muted small">Boiler farm guidance</div>
            </div>
          </div>

          <div class="home-panel-item">
            <div class="home-icon"><i class="bi bi-telephone"></i></div>
            <div>
              <div class="fw-bold">Quick Contact</div>
              <div class="text-muted small">Book online & get help</div>
            </div>
          </div>
        </div>

        <a class="btn btn-theme w-100 mt-3" href="about.php">
          <i class="bi bi-person-badge"></i> About Doctor
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ✅ SERVICES -->
<section id="services" class="mt-5">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 reveal">
    <h3 class="fw-bold mb-0">Popular Services</h3>
    <a class="btn btn-outline-dark btn-sm" href="services.php">See all</a>
  </div>

  <div class="moving-line"></div>

  <div class="row g-3">
    <?php foreach($services as $s):
      $sid = (int)$s['id'];
      $desc = trim($s['description'] ?? "");
      $short = mb_strimwidth($desc, 0, 90, "");
      $rest  = (mb_strlen($desc) > 90) ? mb_substr($desc, 90) : "";
    ?>
    <div class="col-md-4 reveal">
      <div class="home-card">
        <div class="d-flex align-items-start justify-content-between gap-2">
          <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($s['title']); ?></h5>
          <span class="home-price">Rs. <?php echo number_format((float)$s['price'], 2); ?></span>
        </div>

        <div class="text-muted" data-morewrap="svc<?php echo $sid; ?>">
          <?php echo htmlspecialchars($short); ?>
          <?php if($rest !== ""): ?>
            <span class="dots">...</span>
            <span class="more-text"><?php echo htmlspecialchars($rest); ?></span>
          <?php endif; ?>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-3">
          <?php if($rest !== ""): ?>
            <button class="read-more-btn" type="button" data-readmore="svc<?php echo $sid; ?>">Read more</button>
          <?php endif; ?>

          <a class="btn btn-theme btn-sm ms-auto" href="appointment.php?service_id=<?php echo $sid; ?>">
            Explore
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ✅ BLOG -->
<section class="mt-5">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 reveal">
    <h3 class="fw-bold mb-0">Latest Health Tips</h3>
    <a class="btn btn-outline-dark btn-sm" href="blog.php">See all</a>
  </div>

  <div class="moving-line"></div>

  <div class="row g-3">
    <?php foreach($posts as $p):
      $pid = (int)$p['id'];
      $content = trim($p['content'] ?? "");
      $short = mb_strimwidth($content, 0, 120, "");
      $rest  = (mb_strlen($content) > 120) ? mb_substr($content, 120) : "";
    ?>
    <div class="col-md-4 reveal">
      <div class="home-card">
        <div class="fw-bold mb-1"><?php echo htmlspecialchars($p['title']); ?></div>

        <div class="text-muted" data-morewrap="post<?php echo $pid; ?>">
          <?php echo htmlspecialchars($short); ?>
          <?php if($rest !== ""): ?>
            <span class="dots">...</span>
            <span class="more-text"><?php echo htmlspecialchars($rest); ?></span>
          <?php endif; ?>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-3">
          <?php if($rest !== ""): ?>
            <button class="read-more-btn" type="button" data-readmore="post<?php echo $pid; ?>">Read more</button>
          <?php endif; ?>
          <a class="btn btn-outline-dark btn-sm ms-auto" href="post.php?id=<?php echo $pid; ?>">
            Read Full
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include "../includes/footer.php"; ?>