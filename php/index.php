<?php include 'includes/header.php'; ?>

<!-- Home View -->
<div id="home-view">
  <div class="home-hero">
    <h1>Student Admission Portal</h1>
    <p>Streamline your admissions process with manual entry or cutting-edge AI OCR.</p>
  </div>

  <div class="cards-grid">
    <!-- Manual Admission Card -->
    <div class="card" onclick="location.href='admission.php'">
      <div class="card-icon indigo">
        <!-- UserPlus Icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="8.5" cy="7" r="4"></circle>
          <line x1="20" y1="8" x2="20" y2="14"></line>
          <line x1="23" y1="11" x2="17" y2="11"></line>
        </svg>
      </div>
      <h3>Manual Admission</h3>
      <p>Traditional entry with a comprehensive form for full accuracy and details.</p>
      <button class="card-link indigo">
        Open Form 
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
      </button>
    </div>

    <!-- AI Scan Card -->
    <div class="card" onclick="location.href='scan.php'">
      <div class="card-icon purple">
        <!-- Scan Icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 7V5a2 2 0 0 1 2-2h2"></path>
          <path d="M17 3h2a2 2 0 0 1 2 2v2"></path>
          <path d="M21 17v2a2 2 0 0 1-2 2h-2"></path>
          <path d="M7 21H5a2 2 0 0 1-2-2v-2"></path>
          <line x1="7" y1="12" x2="17" y2="12"></line>
        </svg>
      </div>
      <h3>AI OCR Admission</h3>
      <p>Scan written forms with Google Gemini API to auto-fill fields in seconds.</p>
      <button class="card-link purple">
        Scan Now 
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
      </button>
    </div>

    <!-- Profiles Card -->
    <div class="card" onclick="location.href='profiles.php'">
      <div class="card-icon emerald">
        <!-- Users Icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
          <circle cx="9" cy="7" r="4"></circle>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
      </div>
      <h3>Manage Profiles</h3>
      <p>View, edit, or delete submitted admission records. Generate print-ready profiles.</p>
      <button class="card-link emerald">
        View Database 
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
      </button>
    </div>
  </div>

  <div class="stat-bar">
    <div class="stat-bar-text">
      <h4>Total Registered Profiles</h4>
      <p>Server-side storage active</p>
    </div>
    <div id="total-profiles" class="stat-count">0</div>
  </div>
</div>

<script>
  $(document).ready(() => APP.initDashboard());
</script>

<?php include 'includes/footer.php'; ?>
