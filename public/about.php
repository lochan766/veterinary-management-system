<?php include "../includes/header.php"; ?>

<div class="row g-4 align-items-center">

  <!-- ✅ Left: Doctor Intro -->
  <div class="col-lg-7 reveal">
    <div class="section-title mb-2">
      <span class="dot"></span>
      <span class="fw-bold">About Doctor</span>
    </div>

    <h2 class="fw-bold mb-2">Dr. Shakshyam Shah</h2>

    <div class="moving-line"></div>

    <p class="text-muted mb-3">
      I’m <b>Shakshyam Shah</b> from <b>Bajura, Nepal</b>. I have <b>5+ years</b> experience in
      <b>vet & pet care</b>. I also manage <b>Kathmandu Boiler Farm (4000+ birds)</b>.
    </p>

    <div class="d-flex gap-2 flex-wrap mb-3">
      <span class="badge text-bg-dark px-3 py-2">✅ 5+ Years Experience</span>
      <span class="badge text-bg-dark px-3 py-2">🐥 4000+ Birds Farm</span>
      <span class="badge text-bg-dark px-3 py-2">💉 Vaccination</span>
      <span class="badge text-bg-dark px-3 py-2">🏥 Pet Checkup</span>
    </div>

    <div class="card soft-card card-hover p-3 reveal">
      <div class="fw-bold mb-2"><i class="bi bi-stars"></i> My Services</div>
      <ul class="text-muted mb-0">
        <li>Pet checkup & vaccination</li>
        <li>Farm consultation & prevention</li>
        <li>Health tips & guidance</li>
        <li>Bird disease prevention support</li>
      </ul>
    </div>

    <!-- ✅ Moving text ticker (Marquee style) -->
    <div class="ticker mt-4 reveal" aria-label="moving info">
      <div class="ticker-track">
        <span>🐾 Pet Care • Vaccination • Checkup • </span>
        <span>🐥 Boiler Farm Support • Hygiene • Prevention • </span>
        <span>🏥 Quick Appointment • Trusted Care • </span>
        <span>📍 Bajura • Kathmandu • 4000+ Birds • </span>
        <span>🐾 Pet Care • Vaccination • Checkup • </span>
        <span>🐥 Boiler Farm Support • Hygiene • Prevention • </span>
      </div>
    </div>
  </div>

  <!-- ✅ Right: Profile Photo with Animated Ring -->
  <div class="col-lg-5 reveal">
    <div class="card soft-card p-4 text-center">
      <div class="profile-wrap mx-auto">
        <div class="ring"></div>
        <img src="../assets/img/doctor.jpeg" alt="Doctor Profile" class="profile-img">
      </div>

      <h5 class="fw-bold mt-3 mb-1">Dr. Shakshyam Shah</h5>
      <div class="text-muted">Vet & Pet Care Specialist</div>

      <div class="moving-line mt-3"></div>

      <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
        <span class="badge text-bg-light text-dark px-3 py-2">📍 Bajura, Nepal</span>
        <span class="badge text-bg-light text-dark px-3 py-2">🏠 Kathmandu Farm</span>
      </div>

      <a class="btn btn-brand mt-3" href="appointment.php">
        <i class="bi bi-calendar2-check"></i> Book Appointment
      </a>
    </div>
  </div>

</div>

<?php include "../includes/footer.php"; ?>