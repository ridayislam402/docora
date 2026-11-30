<?php
/**
 * DOCORA — Header Include
 * Brand: DOCORA | Designed & Developed by Webmaker
 */
$pageTitle = $pageTitle ?? "Dr. Mahfuzur Rahman — Specialist in Cardiology & Medicine | DOCORA";
$pageDesc  = $pageDesc ?? "Official personal doctor profile & chamber visiting schedule of Dr. Mahfuzur Rahman. Check chamber locations in Dhanmondi & Uttara, visiting hours, fees, and request appointments.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
  <meta name="keywords" content="Doctor in Dhaka, Cardiologist Dhaka, Dr. Mahfuzur Rahman, Popular Diagnostic Dhanmondi doctor serial, Labaid cardiologist, chamber schedule Bangladesh">
  <meta name="author" content="Webmaker">

  <!-- Open Graph / Meta -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
  <meta property="og:image" content="assets/images/doctor-portrait.jpg">

  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Demo Disclaimer Banner -->
  <div class="demo-banner">
    <span class="demo-tag">DEMO PREVIEW</span>
    <span>Professional Doctor Portfolio & Chamber Information Demo. All qualifications & chamber listings are sample representations.</span>
  </div>

  <!-- Top Information Bar -->
  <div class="top-bar d-none d-md-block">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-4">
          <div class="info-item">
            <i data-lucide="phone-call"></i>
            <span>Serial Hotline: <a href="tel:+8801711002233" class="fw-semibold">+880 1711-002233</a></span>
          </div>
          <div class="info-item">
            <i data-lucide="map-pin"></i>
            <span>Dhaka Chambers: Dhanmondi & Uttara</span>
          </div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="top-bar-badge">
            <span class="d-inline-block rounded-circle bg-success me-1" style="width: 6px; height: 6px;"></span>
            Consultations Available
          </div>
          <a href="https://wa.me/8801711002233" target="_blank" class="info-item text-white">
            <i data-lucide="message-circle" class="text-success"></i>
            <span>WhatsApp Serial</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Navigation Header -->
  <header class="docora-header">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between py-2 py-lg-3">
        
        <!-- Brand Logo / Identity -->
        <a href="index.php" class="navbar-brand-wrapper text-decoration-none">
          <div class="brand-icon-box">
            <i data-lucide="activity" style="width: 22px; height: 22px;"></i>
          </div>
          <div class="brand-text-block">
            <h1 class="brand-title">DOC<span>ORA</span></h1>
            <span class="brand-subtitle">Dr. Mahfuzur Rahman</span>
          </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="d-none d-lg-flex align-items-center gap-1 navbar-nav flex-row">
          <a href="#hero" class="nav-link active">Home</a>
          <a href="#about" class="nav-link">About Doctor</a>
          <a href="#specializations" class="nav-link">Specialization</a>
          <a href="#qualifications" class="nav-link">Qualifications</a>
          <a href="#chambers" class="nav-link">
            Chambers
            <span class="badge bg-light text-teal-dark border ms-1" style="font-size: 0.68rem;">3 Loc</span>
          </a>
          <a href="#schedule" class="nav-link">Schedule</a>
          <a href="#fees" class="nav-link">Fees</a>
          <a href="#faq" class="nav-link">FAQ</a>
        </nav>

        <!-- Right Action Button & Mobile Toggle -->
        <div class="d-flex align-items-center gap-2">
          <a href="#appointment" class="btn-docora-primary d-none d-sm-inline-flex">
            <i data-lucide="calendar" style="width: 17px; height: 17px;"></i>
            <span>Book Appointment</span>
          </a>

          <!-- Mobile Hamburger -->
          <button type="button" class="mobile-nav-toggle d-lg-none" id="mobileNavToggle" aria-label="Open Navigation Menu">
            <i data-lucide="menu" style="width: 22px; height: 22px;"></i>
          </button>
        </div>

      </div>
    </div>
  </header>

  <!-- Mobile Drawer Backdrop -->
  <div class="drawer-backdrop" id="drawerBackdrop"></div>

  <!-- Mobile Navigation Drawer -->
  <aside class="mobile-drawer" id="mobileDrawer">
    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <div class="brand-icon-box" style="width: 36px; height: 36px; border-radius: 9px;">
          <i data-lucide="activity" style="width: 18px; height: 18px;"></i>
        </div>
        <div>
          <div class="fw-bold text-navy" style="font-size: 1.15rem; line-height: 1;">DOCORA</div>
          <small class="text-muted" style="font-size: 0.72rem;">Dr. Mahfuzur Rahman</small>
        </div>
      </div>
      <button type="button" class="drawer-close-btn" id="drawerCloseBtn" aria-label="Close Navigation">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <!-- Drawer Navigation Links -->
    <nav class="drawer-nav">
      <a href="#hero"><span class="d-flex align-items-center gap-2"><i data-lucide="home" style="width: 16px;"></i> Home</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#about"><span class="d-flex align-items-center gap-2"><i data-lucide="user" style="width: 16px;"></i> About Doctor</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#specializations"><span class="d-flex align-items-center gap-2"><i data-lucide="heart-pulse" style="width: 16px;"></i> Specialization</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#qualifications"><span class="d-flex align-items-center gap-2"><i data-lucide="graduation-cap" style="width: 16px;"></i> Qualifications</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#chambers"><span class="d-flex align-items-center gap-2"><i data-lucide="map-pin" style="width: 16px;"></i> Chambers & Locations</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#schedule"><span class="d-flex align-items-center gap-2"><i data-lucide="clock" style="width: 16px;"></i> Visiting Schedule</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#fees"><span class="d-flex align-items-center gap-2"><i data-lucide="badge-dollar-sign" style="width: 16px;"></i> Consultation Fees</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
      <a href="#faq"><span class="d-flex align-items-center gap-2"><i data-lucide="help-circle" style="width: 16px;"></i> Patient FAQ</span><i data-lucide="chevron-right" style="width: 14px;"></i></a>
    </nav>

    <!-- Drawer Fast Contact -->
    <div class="mt-auto pt-3 border-top">
      <div class="p-3 bg-light rounded-3 mb-3 border">
        <div class="d-flex align-items-center gap-2 mb-1">
          <span class="status-dot"></span>
          <span class="small fw-bold text-navy">Direct Chamber Serial</span>
        </div>
        <a href="tel:+8801711002233" class="fw-bold text-teal d-block" style="font-size: 1.1rem;">+880 1711-002233</a>
        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Sat – Thu: 10:00 AM – 9:00 PM</small>
      </div>

      <a href="#appointment" class="btn-docora-primary w-100 justify-content-center mb-2">
        <i data-lucide="calendar" style="width: 16px;"></i> Book Appointment
      </a>
      <a href="https://wa.me/8801711002233" target="_blank" class="btn-docora-whatsapp w-100 justify-content-center">
        <i data-lucide="message-circle" style="width: 16px;"></i> WhatsApp Serial
      </a>
    </div>
  </aside>
