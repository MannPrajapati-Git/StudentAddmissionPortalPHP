<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Admission Portal | Akash Technolabs</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div id="toast-container" class="toast-container print-hidden"></div>

<!-- Navbar -->
<nav class="navbar print-hidden">
  <div class="navbar-inner">
    <div class="logo" onclick="location.href='index.php'">Akash Technolabs</div>
    <div class="nav-links">
      <?php $page = basename($_SERVER['PHP_SELF']); ?>

      <button onclick="location.href='index.php'"
        class="nav-btn <?php echo $page==='index.php'?'active':''; ?>">
        <!-- Home icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        <span class="nav-label">Home</span>
      </button>

      <button onclick="location.href='admission.php'"
        class="nav-btn <?php echo $page==='admission.php'?'active':''; ?>">
        <!-- UserPlus icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/>
          <line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
        </svg>
        <span class="nav-label">Manual Form</span>
      </button>

      <button onclick="location.href='scan.php'"
        class="nav-btn <?php echo $page==='scan.php'?'active':''; ?>">
        <!-- Scan icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/>
          <path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
          <line x1="7" y1="12" x2="17" y2="12"/>
        </svg>
        <span class="nav-label">AI Scan</span>
      </button>

      <button onclick="location.href='profiles.php'"
        class="nav-btn <?php echo $page==='profiles.php'?'active':''; ?>">
        <!-- Users icon -->
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <span class="nav-label">Profiles</span>
      </button>
    </div>
  </div>
</nav>

<main class="main-content">
