<?php
// includes/footer.php
?>
</div> <!-- ✅ container end -->

<footer class="bg-dark text-white mt-5">
  <div class="container py-4">
    <div class="row g-3 align-items-start">
      <div class="col-md-6">
        <h5 class="fw-bold mb-1">Shakshyam Vet & Pet Care</h5>
        <p class="mb-2 text-white-50">
          Bajura, Nepal • 5+ years experience • Kathmandu Boiler Farm (4000+)
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <span class="badge text-bg-light text-dark">Vet & Pet Care</span>
          <span class="badge text-bg-light text-dark">Farm Consultation</span>
          <span class="badge text-bg-light text-dark">Vaccination</span>
        </div>
      </div>

      <div class="col-md-6 text-md-end">
        <div class="mb-2">
          <a class="text-white-50 me-3" href="../admin/login.php">
            <i class="bi bi-shield-lock"></i> Admin Login
          </a>
        </div>

        <div class="d-flex justify-content-md-end gap-3">
          <a class="text-white-50" href="#"><i class="bi bi-facebook"></i></a>
          <a class="text-white-50" href="#"><i class="bi bi-instagram"></i></a>
          <a class="text-white-50" href="#"><i class="bi bi-whatsapp"></i></a>
        </div>

        <div class="text-white-50 small mt-2">
          © <?php echo date("Y"); ?> Shakshyam Vet. All rights reserved.
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- ✅ Back to Top Button -->
<button class="backtop" type="button" aria-label="Back to top">↑</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Your Combined JS (Public + Admin) -->
<script src="../assets/js/app.js"></script>

</body>
</html>