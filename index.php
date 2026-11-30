<?php
/**
 * DOCORA — Homepage (Phase 1)
 * Brand: DOCORA | Designed & Developed by Webmaker
 */
$pageTitle = "Prof. Dr. Mahfuzur Rahman — Specialist Cardiologist in Dhaka | DOCORA";
$pageDesc  = "Official profile & chamber schedule of Prof. Dr. Mahfuzur Rahman (FCPS, MD). View chamber locations at Popular Dhanmondi, Labaid & Medinova Uttara, visiting hours, fees & book serials.";
require_once __DIR__ . '/includes/header.php';
?>

<!-- ========================================================================
     HERO SECTION
     ======================================================================== -->
<section class="hero-section" id="hero">
  <div class="hero-shape-1"></div>
  <div class="hero-shape-2"></div>

  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center g-4 g-lg-5">
      
      <!-- Left Column: Doctor Identity & Intro -->
      <div class="col-lg-7 text-start">
        
        <div class="hero-badge-wrap">
          <div class="section-label">
            <i data-lucide="shield-check"></i>
            <span>PERSONAL DOCTOR PROFILE</span>
          </div>
        </div>

        <h1 class="hero-title">
          Dedicated to Your Health.<br class="d-none d-sm-inline">
          Committed to Your Care.
        </h1>

        <div class="hero-doctor-name">
          <span>Prof. Dr. Mahfuzur Rahman</span>
        </div>

        <div class="hero-designation">
          Associate Professor &amp; Senior Consultant — Clinical &amp; Interventional Cardiology
        </div>

        <p class="hero-intro-text">
          Providing compassionate, evidence-based cardiovascular care, advanced clinical evaluations, and dedicated patient management across leading cardiac centers in Dhaka, Bangladesh.
        </p>

        <!-- Academic Credentials Pills -->
        <div class="hero-qualification-pills">
          <div class="hero-pill">
            <i data-lucide="award"></i>
            <span>MBBS (DMC)</span>
          </div>
          <div class="hero-pill">
            <i data-lucide="check-circle-2"></i>
            <span>BCS (Health)</span>
          </div>
          <div class="hero-pill">
            <i data-lucide="bookmark"></i>
            <span>FCPS (Medicine)</span>
          </div>
          <div class="hero-pill">
            <i data-lucide="heart"></i>
            <span>MD (Cardiology, NICVD)</span>
          </div>
          <div class="hero-pill">
            <i data-lucide="globe"></i>
            <span>FACC (USA)</span>
          </div>
        </div>

        <!-- Hero Action Buttons -->
        <div class="hero-action-group">
          <a href="#appointment" class="btn-docora-primary">
            <i data-lucide="calendar" style="width: 18px; height: 18px;"></i>
            <span>Book an Appointment</span>
          </a>
          <a href="#chambers" class="btn-docora-secondary">
            <i data-lucide="map-pin" style="width: 18px; height: 18px;"></i>
            <span>View Chamber Locations</span>
          </a>
          <a href="https://wa.me/8801711002233" target="_blank" class="btn-docora-whatsapp d-none d-md-inline-flex">
            <i data-lucide="message-circle" style="width: 18px; height: 18px;"></i>
            <span>WhatsApp Serial</span>
          </a>
        </div>

      </div>

      <!-- Right Column: Doctor Portrait & Floating Highlights -->
      <div class="col-lg-5">
        <div class="hero-portrait-wrapper">
          <div class="hero-portrait-backdrop"></div>
          
          <!-- Floating Status Badge (Top) -->
          <div class="floating-badge floating-badge-top">
            <span class="status-dot"></span>
            <div class="floating-badge-text">
              <div class="title">Available for Consultation</div>
              <div class="subtitle">Dhanmondi &amp; Uttara Chambers</div>
            </div>
          </div>

          <!-- Doctor Image Card -->
          <div class="hero-portrait-card">
            <img 
              src="assets/images/doctor-portrait.jpg" 
              alt="Prof. Dr. Mahfuzur Rahman - Senior Consultant Cardiologist" 
              class="hero-portrait-img"
              loading="eager"
            >
          </div>

          <!-- Floating Stat Badge (Bottom) -->
          <div class="floating-badge floating-badge-bottom">
            <div class="floating-badge-icon">
              <i data-lucide="activity"></i>
            </div>
            <div class="floating-badge-text">
              <div class="title">16+ Years Experience</div>
              <div class="subtitle">28,000+ Consultations</div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     PROFESSIONAL HIGHLIGHTS BAR
     ======================================================================== -->
<section class="highlights-bar">
  <div class="container">
    <div class="row g-4 justify-content-between">
      
      <div class="col-6 col-lg-3">
        <div class="highlight-stat-item">
          <div class="highlight-icon-box">
            <i data-lucide="briefcase"></i>
          </div>
          <div>
            <div class="highlight-num"><span class="counter-val" data-target="16">16</span>+</div>
            <div class="highlight-label">Years of Experience</div>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="highlight-stat-item">
          <div class="highlight-icon-box">
            <i data-lucide="users"></i>
          </div>
          <div>
            <div class="highlight-num"><span class="counter-val" data-target="28">28</span>k+</div>
            <div class="highlight-label">Patients Consulted</div>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="highlight-stat-item">
          <div class="highlight-icon-box">
            <i data-lucide="building-2"></i>
          </div>
          <div>
            <div class="highlight-num"><span class="counter-val" data-target="3">3</span></div>
            <div class="highlight-label">Chamber Locations</div>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <div class="highlight-stat-item">
          <div class="highlight-icon-box">
            <i data-lucide="heart-pulse"></i>
          </div>
          <div>
            <div class="highlight-num"><span class="counter-val" data-target="9500">9500</span>+</div>
            <div class="highlight-label">Cardiac Evaluations</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     ABOUT THE DOCTOR SECTION
     ======================================================================== -->
<section class="about-section" id="about">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      
      <!-- Image & BMDC Verification Box -->
      <div class="col-lg-5">
        <div class="about-img-wrapper">
          <img 
            src="assets/images/doctor-consulting.jpg" 
            alt="Dr. Mahfuzur Rahman during medical consultation" 
            class="about-img"
            loading="lazy"
          >
        </div>

        <!-- BMDC Demo Verification Card -->
        <div class="bmdc-badge-card">
          <div class="bmdc-badge-icon">
            <i data-lucide="shield-check"></i>
          </div>
          <div>
            <div class="fw-bold text-navy" style="font-size: 0.9rem;">BMDC Registration: A-48291</div>
            <div class="text-muted" style="font-size: 0.775rem;">Bangladesh Medical &amp; Dental Council (Demo Verified)</div>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="col-lg-7">
        <div class="section-label">
          <i data-lucide="user-check"></i>
          <span>MEET YOUR DOCTOR</span>
        </div>

        <h2 class="section-title">
          Professional Experience with a Patient-Centered Approach.
        </h2>

        <p class="lead text-navy" style="font-size: 1.1rem; font-weight: 500;">
          Prof. Dr. Mahfuzur Rahman is an acclaimed cardiologist and medicine specialist committed to bringing world-standard cardiovascular care to patients in Bangladesh.
        </p>

        <p>
          With advanced training from the National Institute of Cardiovascular Diseases (NICVD) and an international fellowship from the American College of Cardiology (FACC), Dr. Rahman combines rigorous clinical science with a deeply empathetic bedside manner. He has served as Associate Professor of Cardiology at top medical institutions, training young doctors and managing complex cardiac cases.
        </p>

        <!-- Philosophy Quote Box -->
        <div class="philosophy-quote-box">
          <p>
            "Every heartbeat matters. Our philosophy focuses on preventive cardiology, early and accurate diagnostic evaluation, and compassionate patient care tailored to each individual."
          </p>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-sm-6">
            <div class="d-flex align-items-center gap-2">
              <i data-lucide="check-circle" class="text-teal" style="width: 18px; height: 18px;"></i>
              <span class="fw-semibold text-navy small">Evidence-Based Treatment Plans</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-center gap-2">
              <i data-lucide="check-circle" class="text-teal" style="width: 18px; height: 18px;"></i>
              <span class="fw-semibold text-navy small">Preventive Lifestyle &amp; Dietary Guidance</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-center gap-2">
              <i data-lucide="check-circle" class="text-teal" style="width: 18px; height: 18px;"></i>
              <span class="fw-semibold text-navy small">Transparent Consultation &amp; Reporting</span>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-center gap-2">
              <i data-lucide="check-circle" class="text-teal" style="width: 18px; height: 18px;"></i>
              <span class="fw-semibold text-navy small">Accessible Multi-Chamber Visiting</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     SPECIALIZATIONS & CLINICAL FOCUS
     ======================================================================== -->
<section class="py-5 bg-white border-top border-bottom" id="specializations">
  <div class="container py-4">
    
    <div class="text-center mb-5">
      <div class="section-label">
        <i data-lucide="heart-pulse"></i>
        <span>CLINICAL EXPERTISE</span>
      </div>
      <h2 class="section-title">Specialization &amp; Areas of Care</h2>
      <p class="section-desc">
        Offering specialized consultations across general medicine and advanced cardiovascular disciplines with high diagnostic precision.
      </p>
    </div>

    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="activity"></i>
          </div>
          <h3 class="specialty-title">Clinical Cardiology</h3>
          <p class="specialty-desc">
            Comprehensive diagnosis and therapeutic management of ischemic heart disease, angina, coronary artery conditions, and chronic cardiovascular ailments.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">Angina</span>
            <span class="specialty-tag">CAD</span>
            <span class="specialty-tag">Chest Pain</span>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="gauge"></i>
          </div>
          <h3 class="specialty-title">Hypertension &amp; Vascular Care</h3>
          <p class="specialty-desc">
            Expert management of resistant hypertension, arterial pressure monitoring, dyslipidemia, and prevention of target organ damage.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">High Blood Pressure</span>
            <span class="specialty-tag">Cholesterol</span>
            <span class="specialty-tag">Vascular</span>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="heart-handshake"></i>
          </div>
          <h3 class="specialty-title">Heart Failure &amp; Arrhythmia</h3>
          <p class="specialty-desc">
            Specialized therapeutic regimens for congestive heart failure, cardiomyopathy, heart palpitations, atrial fibrillation, and rhythm monitoring.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">Heart Failure</span>
            <span class="specialty-tag">Arrhythmia</span>
            <span class="specialty-tag">ECG / Holter</span>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="scan-line"></i>
          </div>
          <h3 class="specialty-title">Echocardiography &amp; Diagnostics</h3>
          <p class="specialty-desc">
            Color Doppler Echocardiography, 2D Echo interpretation, Exercise Tolerance Test (ETT) evaluation, and non-invasive cardiovascular assessment.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">2D Echo</span>
            <span class="specialty-tag">Color Doppler</span>
            <span class="specialty-tag">ETT Review</span>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="shield-plus"></i>
          </div>
          <h3 class="specialty-title">Preventive Cardiac Care</h3>
          <p class="specialty-desc">
            Proactive cardiovascular risk screening for diabetic patients, family history risk reduction, smoking cessation counseling, and cardiac fitness.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">Risk Assessment</span>
            <span class="specialty-tag">Diabetic Heart</span>
            <span class="specialty-tag">Lifestyle</span>
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-6 col-lg-4">
        <div class="specialty-card">
          <div class="specialty-icon-box">
            <i data-lucide="stethoscope"></i>
          </div>
          <h3 class="specialty-title">Internal Medicine Consultation</h3>
          <p class="specialty-desc">
            Holistic management of adult general medical problems, diabetes-cardiac overlap, respiratory comorbidities, and multisystem clinical evaluations.
          </p>
          <div class="specialty-tags">
            <span class="specialty-tag">Internal Medicine</span>
            <span class="specialty-tag">Comorbidities</span>
            <span class="specialty-tag">FCPS Care</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     QUALIFICATIONS & EXPERIENCE SECTION
     ======================================================================== -->
<section class="py-5" id="qualifications">
  <div class="container py-4">
    
    <div class="row g-4 g-lg-5">
      
      <!-- Left: Educational Qualifications -->
      <div class="col-lg-6">
        <div class="section-label">
          <i data-lucide="graduation-cap"></i>
          <span>ACADEMIC BACKGROUND</span>
        </div>
        <h2 class="h3 font-heading mb-4 text-navy">Educational Qualifications</h2>
        <p class="text-muted small mb-4">
          All medical degrees achieved through prestigious national medical colleges, the Bangladesh College of Physicians and Surgeons, and international specialty bodies.
        </p>

        <!-- Degree Item 1 -->
        <div class="timeline-card">
          <div class="degree-badge">FACC (USA)</div>
          <h4 class="timeline-title">Fellow of the American College of Cardiology</h4>
          <div class="timeline-institution">
            <i data-lucide="map-pin" style="width: 14px;"></i>
            <span>American College of Cardiology (ACC), Washington D.C., USA</span>
          </div>
          <div class="timeline-year">
            <i data-lucide="calendar" style="width: 13px;"></i>
            <span>Conferred 2020</span>
          </div>
        </div>

        <!-- Degree Item 2 -->
        <div class="timeline-card">
          <div class="degree-badge">MD (Cardiology)</div>
          <h4 class="timeline-title">Doctor of Medicine in Cardiology</h4>
          <div class="timeline-institution">
            <i data-lucide="map-pin" style="width: 14px;"></i>
            <span>National Institute of Cardiovascular Diseases (NICVD), Dhaka</span>
          </div>
          <div class="timeline-year">
            <i data-lucide="calendar" style="width: 13px;"></i>
            <span>Passing Year: 2017</span>
          </div>
        </div>

        <!-- Degree Item 3 -->
        <div class="timeline-card">
          <div class="degree-badge">FCPS (Medicine)</div>
          <h4 class="timeline-title">Fellowship in Internal Medicine</h4>
          <div class="timeline-institution">
            <i data-lucide="map-pin" style="width: 14px;"></i>
            <span>Bangladesh College of Physicians and Surgeons (BCPS)</span>
          </div>
          <div class="timeline-year">
            <i data-lucide="calendar" style="width: 13px;"></i>
            <span>Passing Year: 2013</span>
          </div>
        </div>

        <!-- Degree Item 4 -->
        <div class="timeline-card">
          <div class="degree-badge">MBBS</div>
          <h4 class="timeline-title">Bachelor of Medicine &amp; Bachelor of Surgery</h4>
          <div class="timeline-institution">
            <i data-lucide="map-pin" style="width: 14px;"></i>
            <span>Dhaka Medical College (DMC), University of Dhaka</span>
          </div>
          <div class="timeline-year">
            <i data-lucide="calendar" style="width: 13px;"></i>
            <span>Passing Year: 2007 (28th BCS Cadre)</span>
          </div>
        </div>

      </div>

      <!-- Right: Professional Career Experience Timeline -->
      <div class="col-lg-6">
        <div class="section-label">
          <i data-lucide="briefcase"></i>
          <span>CAREER TIMELINE</span>
        </div>
        <h2 class="h3 font-heading mb-4 text-navy">Professional Experience</h2>
        <p class="text-muted small mb-4">
          A distinguished 16+ year career spanning government teaching hospitals, specialized cardiac institutes, and renowned consultation chambers.
        </p>

        <!-- Exp Item 1 -->
        <div class="timeline-card border-start border-3 border-teal">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <span class="badge bg-teal-soft text-teal-dark fw-bold px-2 py-1" style="font-size: 0.725rem;">CURRENT APPOINTMENT</span>
            <span class="timeline-year"><i data-lucide="clock" style="width: 13px;"></i> 2021 – Present</span>
          </div>
          <h4 class="timeline-title">Associate Professor &amp; Senior Consultant</h4>
          <div class="timeline-institution">
            <i data-lucide="building" style="width: 14px;"></i>
            <span>Department of Cardiology — Leading Tertiary Care Institute, Dhaka</span>
          </div>
          <p class="small text-muted mb-0 mt-2">
            Leading clinical cardiology inpatient management, outpatient clinics, and postgraduate cardiology resident guidance.
          </p>
        </div>

        <!-- Exp Item 2 -->
        <div class="timeline-card">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <span class="badge bg-light text-navy fw-semibold px-2 py-1" style="font-size: 0.725rem;">PREVIOUS ROLE</span>
            <span class="timeline-year"><i data-lucide="clock" style="width: 13px;"></i> 2017 – 2021</span>
          </div>
          <h4 class="timeline-title">Assistant Professor of Cardiology</h4>
          <div class="timeline-institution">
            <i data-lucide="building" style="width: 14px;"></i>
            <span>Dhaka Medical College Hospital (DMCH)</span>
          </div>
          <p class="small text-muted mb-0 mt-2">
            Conducted coronary care unit (CCU) management, emergency cardiac resuscitations, and undergraduate MBBS lectures.
          </p>
        </div>

        <!-- Exp Item 3 -->
        <div class="timeline-card">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <span class="badge bg-light text-navy fw-semibold px-2 py-1" style="font-size: 0.725rem;">FELLOWSHIP &amp; RESIDENCY</span>
            <span class="timeline-year"><i data-lucide="clock" style="width: 13px;"></i> 2013 – 2017</span>
          </div>
          <h4 class="timeline-title">Clinical Fellow &amp; MD Resident</h4>
          <div class="timeline-institution">
            <i data-lucide="building" style="width: 14px;"></i>
            <span>National Institute of Cardiovascular Diseases (NICVD), Sher-e-Bangla Nagar</span>
          </div>
          <p class="small text-muted mb-0 mt-2">
            Specialized clinical training in echocardiography, catheterization laboratory observation, and acute coronary syndrome care.
          </p>
        </div>

        <!-- Exp Item 4 -->
        <div class="timeline-card">
          <div class="d-flex align-items-center justify-content-between mb-1">
            <span class="badge bg-light text-navy fw-semibold px-2 py-1" style="font-size: 0.725rem;">RESIDENCY</span>
            <span class="timeline-year"><i data-lucide="clock" style="width: 13px;"></i> 2008 – 2013</span>
          </div>
          <h4 class="timeline-title">Medical Officer &amp; Resident Physician</h4>
          <div class="timeline-institution">
            <i data-lucide="building" style="width: 14px;"></i>
            <span>Department of Internal Medicine, DMCH &amp; BCS Health Service</span>
          </div>
          <p class="small text-muted mb-0 mt-2">
            Comprehensive hospital rotations in emergency medicine, adult inpatient wards, and general clinical medicine.
          </p>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     CHAMBER LOCATIONS — CORE FEATURE
     ======================================================================== -->
<section class="py-5 bg-white border-top border-bottom" id="chambers">
  <div class="container py-4">
    
    <div class="text-center mb-5">
      <div class="section-label">
        <i data-lucide="map-pin"></i>
        <span>CHAMBER LOCATIONS</span>
      </div>
      <h2 class="section-title">Where Does the Doctor Practice?</h2>
      <p class="section-desc">
        Dr. Mahfuzur Rahman conducts regular patient consultations across three well-connected diagnostic facilities in Dhaka. Choose the chamber most convenient for you.
      </p>
    </div>

    <div class="row g-4">
      
      <!-- CHAMBER 01: POPULAR DHANMONDI -->
      <div class="col-lg-4 col-md-6">
        <div class="chamber-card">
          <div class="chamber-img-wrap">
            <img 
              src="assets/images/chamber-1.jpg" 
              alt="Popular Diagnostic Centre Dhanmondi" 
              class="chamber-img"
              loading="lazy"
            >
            <span class="chamber-badge-pill">CHAMBER 01</span>
            <span class="chamber-badge-status">
              <span class="status-dot"></span> Active Evening
            </span>
          </div>

          <div class="chamber-body">
            <h3 class="chamber-name">Popular Diagnostic Centre</h3>
            <div class="chamber-area">
              <i data-lucide="map-pin" style="width: 15px;"></i>
              <span>Dhanmondi, Dhaka</span>
            </div>

            <ul class="chamber-info-list">
              <li class="chamber-info-item">
                <i data-lucide="navigation"></i>
                <span><strong>Address:</strong> House 16, Road 2, Dhanmondi R/A, Dhaka - 1205</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="compass"></i>
                <span><strong>Landmark:</strong> Opposite Dhaka City College &amp; Science Lab</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="calendar"></i>
                <span><strong>Visiting Days:</strong> Saturday to Thursday (Friday Closed)</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="clock"></i>
                <span><strong>Visiting Time:</strong> 5:00 PM – 9:00 PM (Evening)</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="phone"></i>
                <span><strong>Appointment:</strong> +880 9613-787801 / 01711-002233</span>
              </li>
            </ul>

            <!-- Fee info -->
            <div class="chamber-fee-box">
              <div>
                <p class="chamber-fee-title">New Patient Fee</p>
                <p class="chamber-fee-amount">৳1,200</p>
              </div>
              <div class="text-end border-start ps-3">
                <p class="chamber-fee-title">Follow-up (30d)</p>
                <p class="chamber-fee-amount" style="font-size: 1.1rem; color: var(--navy-700);">৳800</p>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="chamber-actions-grid">
              <a href="tel:+8801711002233" class="btn-docora-secondary justify-content-center" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="phone-call" style="width: 14px;"></i> Call Serial
              </a>
              <button type="button" class="btn-docora-whatsapp justify-content-center btn-chamber-wa" data-chamber="Popular Diagnostic Centre, Dhanmondi" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="message-circle" style="width: 14px;"></i> WhatsApp
              </button>
              <a href="https://maps.google.com/?q=Popular+Diagnostic+Centre+Dhanmondi+Dhaka" target="_blank" class="btn-docora-outline-teal justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="map" style="width: 14px;"></i> Get Directions
              </a>
              <a href="#appointment" class="btn-docora-primary justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="calendar" style="width: 14px;"></i> Request Visit
              </a>
            </div>

          </div>
        </div>
      </div>

      <!-- CHAMBER 02: LABAID DHANMONDI -->
      <div class="col-lg-4 col-md-6">
        <div class="chamber-card">
          <div class="chamber-img-wrap">
            <img 
              src="assets/images/chamber-2.jpg" 
              alt="Labaid Specialized Hospital Dhanmondi" 
              class="chamber-img"
              loading="lazy"
            >
            <span class="chamber-badge-pill">CHAMBER 02</span>
            <span class="chamber-badge-status">
              <span class="status-dot"></span> Active Morning
            </span>
          </div>

          <div class="chamber-body">
            <h3 class="chamber-name">Labaid Specialized Hospital</h3>
            <div class="chamber-area">
              <i data-lucide="map-pin" style="width: 15px;"></i>
              <span>Dhanmondi, Dhaka</span>
            </div>

            <ul class="chamber-info-list">
              <li class="chamber-info-item">
                <i data-lucide="navigation"></i>
                <span><strong>Address:</strong> House 06, Road 04, Dhanmondi, Dhaka - 1205</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="compass"></i>
                <span><strong>Landmark:</strong> Near Science Lab Overbridge, Mirpur Rd</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="calendar"></i>
                <span><strong>Visiting Days:</strong> Sunday, Tuesday &amp; Thursday</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="clock"></i>
                <span><strong>Visiting Time:</strong> 10:00 AM – 1:00 PM (Morning)</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="phone"></i>
                <span><strong>Appointment:</strong> Hotline 10606 / 01766-663300</span>
              </li>
            </ul>

            <!-- Fee info -->
            <div class="chamber-fee-box">
              <div>
                <p class="chamber-fee-title">New Patient Fee</p>
                <p class="chamber-fee-amount">৳1,500</p>
              </div>
              <div class="text-end border-start ps-3">
                <p class="chamber-fee-title">Follow-up (30d)</p>
                <p class="chamber-fee-amount" style="font-size: 1.1rem; color: var(--navy-700);">৳1,000</p>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="chamber-actions-grid">
              <a href="tel:10606" class="btn-docora-secondary justify-content-center" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="phone-call" style="width: 14px;"></i> Call 10606
              </a>
              <button type="button" class="btn-docora-whatsapp justify-content-center btn-chamber-wa" data-chamber="Labaid Specialized Hospital, Dhanmondi" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="message-circle" style="width: 14px;"></i> WhatsApp
              </button>
              <a href="https://maps.google.com/?q=Labaid+Specialized+Hospital+Dhanmondi+Dhaka" target="_blank" class="btn-docora-outline-teal justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="map" style="width: 14px;"></i> Get Directions
              </a>
              <a href="#appointment" class="btn-docora-primary justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="calendar" style="width: 14px;"></i> Request Visit
              </a>
            </div>

          </div>
        </div>
      </div>

      <!-- CHAMBER 03: MEDINOVA UTTARA -->
      <div class="col-lg-4 col-md-6">
        <div class="chamber-card">
          <div class="chamber-img-wrap">
            <img 
              src="assets/images/chamber-3.jpg" 
              alt="Medinova Medical Services Uttara" 
              class="chamber-img"
              loading="lazy"
            >
            <span class="chamber-badge-pill">CHAMBER 03</span>
            <span class="chamber-badge-status">
              <span class="status-dot"></span> Active Afternoon
            </span>
          </div>

          <div class="chamber-body">
            <h3 class="chamber-name">Medinova Medical Services</h3>
            <div class="chamber-area">
              <i data-lucide="map-pin" style="width: 15px;"></i>
              <span>Uttara Sector 10, Dhaka</span>
            </div>

            <ul class="chamber-info-list">
              <li class="chamber-info-item">
                <i data-lucide="navigation"></i>
                <span><strong>Address:</strong> Plot 71/A, Road 11, Sector 10, Uttara, Dhaka</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="compass"></i>
                <span><strong>Landmark:</strong> Near Sector 10 Lake View Complex</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="calendar"></i>
                <span><strong>Visiting Days:</strong> Saturday, Monday &amp; Wednesday</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="clock"></i>
                <span><strong>Visiting Time:</strong> 2:30 PM – 4:30 PM (Afternoon)</span>
              </li>
              <li class="chamber-info-item">
                <i data-lucide="phone"></i>
                <span><strong>Appointment:</strong> +880 1819-889900</span>
              </li>
            </ul>

            <!-- Fee info -->
            <div class="chamber-fee-box">
              <div>
                <p class="chamber-fee-title">New Patient Fee</p>
                <p class="chamber-fee-amount">৳1,000</p>
              </div>
              <div class="text-end border-start ps-3">
                <p class="chamber-fee-title">Follow-up (30d)</p>
                <p class="chamber-fee-amount" style="font-size: 1.1rem; color: var(--navy-700);">৳700</p>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="chamber-actions-grid">
              <a href="tel:+8801819889900" class="btn-docora-secondary justify-content-center" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="phone-call" style="width: 14px;"></i> Call Serial
              </a>
              <button type="button" class="btn-docora-whatsapp justify-content-center btn-chamber-wa" data-chamber="Medinova Medical Services, Uttara" style="font-size: 0.85rem; padding: 0.55rem 0.75rem;">
                <i data-lucide="message-circle" style="width: 14px;"></i> WhatsApp
              </button>
              <a href="https://maps.google.com/?q=Medinova+Medical+Services+Uttara+Dhaka" target="_blank" class="btn-docora-outline-teal justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="map" style="width: 14px;"></i> Get Directions
              </a>
              <a href="#appointment" class="btn-docora-primary justify-content-center" style="font-size: 0.85rem;">
                <i data-lucide="calendar" style="width: 14px;"></i> Request Visit
              </a>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     WEEKLY VISITING SCHEDULE MATRIX
     ======================================================================== -->
<section class="py-5" id="schedule">
  <div class="container py-4">
    
    <div class="text-center mb-5">
      <div class="section-label">
        <i data-lucide="calendar-clock"></i>
        <span>DAY-BY-DAY ROUTINE</span>
      </div>
      <h2 class="section-title">Weekly Visiting Schedule</h2>
      <p class="section-desc">
        Each chamber has separate, dedicated visiting hours. Please check the doctor’s schedule below before visiting or requesting an appointment serial.
      </p>
    </div>

    <!-- Chamber Filter Tabs -->
    <div class="schedule-tabs-nav justify-content-center">
      <button type="button" class="schedule-tab-btn active" data-filter="all">All Chambers</button>
      <button type="button" class="schedule-tab-btn" data-filter="popular">Popular Diagnostic (Dhanmondi)</button>
      <button type="button" class="schedule-tab-btn" data-filter="labaid">Labaid Hospital (Dhanmondi)</button>
      <button type="button" class="schedule-tab-btn" data-filter="medinova">Medinova (Uttara)</button>
    </div>

    <!-- Schedule Matrix Day Cards -->
    <div class="schedule-matrix-wrapper">
      
      <!-- SATURDAY -->
      <div class="schedule-day-card" data-chambers="popular medinova">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Saturday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Afternoon Session</span>
            <span class="session-chamber-name">Medinova Medical (Uttara)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 2:30 PM – 4:30 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Saturday
          </a>
        </div>
      </div>

      <!-- SUNDAY -->
      <div class="schedule-day-card" data-chambers="labaid popular">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Sunday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Morning Session</span>
            <span class="session-chamber-name">Labaid Specialized Hospital (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 10:00 AM – 1:00 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Sunday
          </a>
        </div>
      </div>

      <!-- MONDAY -->
      <div class="schedule-day-card" data-chambers="popular medinova">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Monday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Afternoon Session</span>
            <span class="session-chamber-name">Medinova Medical (Uttara)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 2:30 PM – 4:30 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Monday
          </a>
        </div>
      </div>

      <!-- TUESDAY -->
      <div class="schedule-day-card" data-chambers="labaid popular">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Tuesday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Morning Session</span>
            <span class="session-chamber-name">Labaid Specialized Hospital (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 10:00 AM – 1:00 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Tuesday
          </a>
        </div>
      </div>

      <!-- WEDNESDAY -->
      <div class="schedule-day-card" data-chambers="popular medinova">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Wednesday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Afternoon Session</span>
            <span class="session-chamber-name">Medinova Medical (Uttara)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 2:30 PM – 4:30 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Wednesday
          </a>
        </div>
      </div>

      <!-- THURSDAY -->
      <div class="schedule-day-card" data-chambers="labaid popular">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-open">Open</span>
          <h4 class="schedule-day-name">Thursday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item">
            <span class="session-type">Morning Session</span>
            <span class="session-chamber-name">Labaid Specialized Hospital (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 10:00 AM – 1:00 PM</span>
          </div>
          <div class="schedule-session-item">
            <span class="session-type">Evening Session</span>
            <span class="session-chamber-name">Popular Diagnostic (Dhanmondi)</span>
            <span class="session-timing"><i data-lucide="clock" style="width: 13px;"></i> 5:00 PM – 9:00 PM</span>
          </div>
        </div>
        <div>
          <a href="#appointment" class="btn-docora-outline-teal py-1 px-3" style="font-size: 0.8rem;">
            Book Thursday
          </a>
        </div>
      </div>

      <!-- FRIDAY -->
      <div class="schedule-day-card is-closed" data-chambers="popular labaid medinova">
        <div class="schedule-day-header">
          <span class="schedule-day-badge badge-closed">Closed</span>
          <h4 class="schedule-day-name">Friday</h4>
        </div>
        <div class="schedule-sessions-list">
          <div class="schedule-session-item bg-white">
            <span class="session-type text-danger">Chambers Closed</span>
            <span class="session-chamber-name text-muted">Weekly Routine Off-Day</span>
            <span class="session-timing text-muted"><i data-lucide="alert-circle" style="width: 13px;"></i> Emergency On-Call for In-Patients Only</span>
          </div>
        </div>
        <div>
          <span class="badge bg-light text-muted border px-3 py-2 small">No OPD Routine</span>
        </div>
      </div>

    </div>

    <!-- Small Advisory -->
    <div class="mt-4 p-3 rounded-3 bg-light border text-center text-muted small">
      <i data-lucide="info" class="text-teal me-1" style="width: 15px; height: 15px; display: inline-block; vertical-align: middle;"></i>
      <strong>Schedule Advisory:</strong> Visiting hours are subject to doctor's clinical duties and emergency hospital calls. Patients are strongly advised to call the chamber serial desk beforehand to confirm daily arrival time.
    </div>

  </div>
</section>

<!-- ========================================================================
     CONSULTATION FEES & POLICY
     ======================================================================== -->
<section class="py-5 bg-white border-top border-bottom" id="fees">
  <div class="container py-4">
    
    <div class="text-center mb-5">
      <div class="section-label">
        <i data-lucide="badge-dollar-sign"></i>
        <span>TRANSPARENT PRICING</span>
      </div>
      <h2 class="section-title">Consultation Fees by Chamber</h2>
      <p class="section-desc">
        Doctor consultation fees vary slightly based on each hospital / diagnostic center facility policy. Clear and upfront consultation charges are listed below.
      </p>
    </div>

    <div class="row g-4">
      
      <!-- Fee Card 1: Popular -->
      <div class="col-lg-4 col-md-6">
        <div class="fee-card featured">
          <div class="fee-badge-popular">Most Visited</div>
          <h3 class="fee-chamber-name">Popular Diagnostic Centre</h3>
          <div class="fee-chamber-loc">Dhanmondi, Dhaka</div>
          
          <div class="fee-price-tag">
            ৳1,200 <span>BDT</span>
          </div>
          <div class="fee-sub-label">First / New Patient Consultation</div>

          <ul class="fee-features-list">
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span><strong>Follow-up Fee:</strong> ৳800 (within 30 days)</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Comprehensive cardiac examination &amp; history</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>ECG &amp; previous investigation report review</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Detailed lifestyle, diet &amp; medication prescription</span>
            </li>
          </ul>

          <a href="#appointment" class="btn-docora-primary w-100 justify-content-center">
            Select This Chamber
          </a>
        </div>
      </div>

      <!-- Fee Card 2: Labaid -->
      <div class="col-lg-4 col-md-6">
        <div class="fee-card">
          <h3 class="fee-chamber-name">Labaid Specialized Hospital</h3>
          <div class="fee-chamber-loc">Dhanmondi, Dhaka</div>
          
          <div class="fee-price-tag">
            ৳1,500 <span>BDT</span>
          </div>
          <div class="fee-sub-label">First / New Patient Consultation</div>

          <ul class="fee-features-list">
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span><strong>Follow-up Fee:</strong> ৳1,000 (within 30 days)</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Tertiary cardiac hospital infrastructure</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>In-hospital admission and interventional referral</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Morning session OPD consultation</span>
            </li>
          </ul>

          <a href="#appointment" class="btn-docora-secondary w-100 justify-content-center">
            Select This Chamber
          </a>
        </div>
      </div>

      <!-- Fee Card 3: Medinova -->
      <div class="col-lg-4 col-md-6">
        <div class="fee-card">
          <h3 class="fee-chamber-name">Medinova Medical Services</h3>
          <div class="fee-chamber-loc">Uttara, Dhaka</div>
          
          <div class="fee-price-tag">
            ৳1,000 <span>BDT</span>
          </div>
          <div class="fee-sub-label">First / New Patient Consultation</div>

          <ul class="fee-features-list">
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span><strong>Follow-up Fee:</strong> ৳700 (within 30 days)</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Convenient Uttara / North Dhaka location</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Full diagnostic laboratory support on premise</span>
            </li>
            <li class="fee-feature-item">
              <i data-lucide="check"></i>
              <span>Afternoon session OPD consultation</span>
            </li>
          </ul>

          <a href="#appointment" class="btn-docora-secondary w-100 justify-content-center">
            Select This Chamber
          </a>
        </div>
      </div>

    </div>

    <!-- Policy Footnote -->
    <div class="mt-4 text-center text-muted small">
      * Note: Follow-up fee rates are valid only upon presentation of the previous original consultation slip within 30 days of the last visit.
    </div>

  </div>
</section>

<!-- ========================================================================
     APPOINTMENT REQUEST SECTION
     ======================================================================== -->
<section class="py-5" id="appointment">
  <div class="container py-4">
    
    <div class="row align-items-center g-4 g-lg-5">
      
      <!-- Left: Context & Instructions -->
      <div class="col-lg-5">
        <div class="section-label">
          <i data-lucide="calendar"></i>
          <span>PLAN YOUR VISIT</span>
        </div>
        <h2 class="section-title">Request an Appointment with Dr. Mahfuzur Rahman</h2>
        <p class="text-muted">
          Choose your preferred chamber and submit your contact details. Our chamber serial desk will contact you via phone or SMS to confirm your serial number and expected timing.
        </p>

        <!-- Process Steps -->
        <div class="d-flex flex-column gap-3 my-4">
          <div class="d-flex align-items-start gap-3">
            <div class="brand-icon-box" style="width: 36px; height: 36px; border-radius: 10px; font-weight: 700;">1</div>
            <div>
              <div class="fw-bold text-navy" style="font-size: 0.95rem;">Select Chamber &amp; Date</div>
              <small class="text-muted">Pick whichever chamber location in Dhanmondi or Uttara suits your schedule.</small>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <div class="brand-icon-box" style="width: 36px; height: 36px; border-radius: 10px; font-weight: 700;">2</div>
            <div>
              <div class="fw-bold text-navy" style="font-size: 0.95rem;">Submit Patient Information</div>
              <small class="text-muted">Provide patient name and an active mobile number to receive confirmation.</small>
            </div>
          </div>
          <div class="d-flex align-items-start gap-3">
            <div class="brand-icon-box" style="width: 36px; height: 36px; border-radius: 10px; font-weight: 700;">3</div>
            <div>
              <div class="fw-bold text-navy" style="font-size: 0.95rem;">Serial Call Confirmation</div>
              <small class="text-muted">Our representative calls to confirm exact serial number and arrival instructions.</small>
            </div>
          </div>
        </div>

        <!-- WhatsApp Alternative Box -->
        <div class="p-3 bg-white rounded-3 border shadow-sm">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i data-lucide="message-circle" class="text-success" style="width: 20px; height: 20px;"></i>
            <span class="fw-bold text-navy" style="font-size: 0.95rem;">Need Instant WhatsApp Booking?</span>
          </div>
          <p class="small text-muted mb-3">
            You can also pre-fill an appointment message directly to our serial coordinator on WhatsApp.
          </p>
          <a href="https://wa.me/8801711002233?text=Assalamu%20Alaikum,%20I%20would%20like%20to%20request%20an%20appointment%20serial%20with%20Prof.%20Dr.%20Mahfuzur%20Rahman." target="_blank" class="btn-docora-whatsapp w-100 justify-content-center">
            <i data-lucide="message-circle" style="width: 16px;"></i> Book via WhatsApp Directly
          </a>
        </div>

      </div>

      <!-- Right: Touch-friendly Form -->
      <div class="col-lg-7">
        <div class="appointment-box">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pb-2 border-bottom">
            <h3 class="h4 font-heading text-navy mb-0">Patient Appointment Request</h3>
            <span class="badge bg-teal-soft text-teal-dark fw-bold">No Advance Payment</span>
          </div>

          <form id="appointmentRequestForm" novalidate>
            
            <div class="row g-3">
              
              <!-- Patient Name -->
              <div class="col-md-6">
                <label for="patientName" class="form-label-docora">
                  <i data-lucide="user" style="width: 14px;"></i> Patient Full Name <span class="text-danger">*</span>
                </label>
                <input 
                  type="text" 
                  class="form-control-docora" 
                  id="patientName" 
                  name="patient_name" 
                  placeholder="e.g. Mohammad Karim" 
                  required
                >
              </div>

              <!-- Mobile Number -->
              <div class="col-md-6">
                <label for="patientPhone" class="form-label-docora">
                  <i data-lucide="phone" style="width: 14px;"></i> Mobile Number <span class="text-danger">*</span>
                </label>
                <input 
                  type="tel" 
                  class="form-control-docora" 
                  id="patientPhone" 
                  name="patient_phone" 
                  placeholder="017XXXXXXXX" 
                  required
                >
                <div class="form-text" style="font-size: 0.725rem;">We will call or SMS this number to confirm the serial.</div>
              </div>

              <!-- Chamber Selection Dropdown -->
              <div class="col-12">
                <label for="appointmentChamberSelect" class="form-label-docora">
                  <i data-lucide="map-pin" style="width: 14px;"></i> Select Chamber Location <span class="text-danger">*</span>
                </label>
                <select class="form-select-docora" id="appointmentChamberSelect" name="chamber_name" required>
                  <option value="" disabled selected>-- Select Your Preferred Chamber --</option>
                  <option value="Popular Diagnostic Centre, Dhanmondi">Popular Diagnostic Centre, Dhanmondi (Sat–Thu, 5:00 PM – 9:00 PM)</option>
                  <option value="Labaid Specialized Hospital, Dhanmondi">Labaid Specialized Hospital, Dhanmondi (Sun, Tue, Thu, 10:00 AM – 1:00 PM)</option>
                  <option value="Medinova Medical Services, Uttara">Medinova Medical Services, Uttara (Sat, Mon, Wed, 2:30 PM – 4:30 PM)</option>
                </select>
              </div>

              <!-- Visual Chamber Selection Cards (for fast click) -->
              <div class="col-12">
                <div class="row g-2">
                  <div class="col-sm-4">
                    <div class="chamber-selection-card text-center" data-value="Popular Diagnostic Centre, Dhanmondi">
                      <div class="fw-bold small text-navy">Popular</div>
                      <div class="text-muted" style="font-size: 0.72rem;">Dhanmondi (Evening)</div>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="chamber-selection-card text-center" data-value="Labaid Specialized Hospital, Dhanmondi">
                      <div class="fw-bold small text-navy">Labaid</div>
                      <div class="text-muted" style="font-size: 0.72rem;">Dhanmondi (Morning)</div>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="chamber-selection-card text-center" data-value="Medinova Medical Services, Uttara">
                      <div class="fw-bold small text-navy">Medinova</div>
                      <div class="text-muted" style="font-size: 0.72rem;">Uttara (Afternoon)</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Preferred Date -->
              <div class="col-md-6">
                <label for="preferredDate" class="form-label-docora">
                  <i data-lucide="calendar-days" style="width: 14px;"></i> Preferred Date <span class="text-danger">*</span>
                </label>
                <input 
                  type="date" 
                  class="form-control-docora" 
                  id="preferredDate" 
                  name="preferred_date" 
                  min="<?php echo date('Y-m-d'); ?>" 
                  required
                >
              </div>

              <!-- Preferred Session -->
              <div class="col-md-6">
                <label for="preferredSession" class="form-label-docora">
                  <i data-lucide="clock" style="width: 14px;"></i> Preferred Session
                </label>
                <select class="form-select-docora" id="preferredSession" name="preferred_session">
                  <option value="Standard Chamber Hours" selected>Standard Chamber Hours</option>
                  <option value="Morning Session (10 AM - 1 PM)">Morning Session (10 AM - 1 PM)</option>
                  <option value="Afternoon Session (2:30 PM - 4:30 PM)">Afternoon Session (2:30 PM - 4:30 PM)</option>
                  <option value="Evening Session (5:00 PM - 9:00 PM)">Evening Session (5:00 PM - 9:00 PM)</option>
                </select>
              </div>

              <!-- Short Clinical Message (Optional) -->
              <div class="col-12">
                <label for="patientMessage" class="form-label-docora">
                  <i data-lucide="file-text" style="width: 14px;"></i> Brief Reason for Visit / Note (Optional)
                </label>
                <textarea 
                  class="form-control-docora" 
                  id="patientMessage" 
                  name="patient_message" 
                  rows="3" 
                  placeholder="e.g., Routine cardiac checkup, high blood pressure follow-up, or previous stent review."
                ></textarea>
                <div class="form-text" style="font-size: 0.725rem;">Please do not submit sensitive personal passwords or payment details here.</div>
              </div>

              <!-- Submit Button -->
              <div class="col-12 mt-4">
                <button type="submit" class="btn-docora-primary w-100 justify-content-center py-3" style="font-size: 1rem;">
                  <i data-lucide="send" style="width: 18px; height: 18px;"></i>
                  <span>Submit Appointment Request</span>
                </button>
              </div>

            </div>
          </form>

          <div class="mt-3 text-center">
            <span class="small text-muted">
              <i data-lucide="lock" style="width: 12px; height: 12px; display: inline-block;"></i>
              Your contact details are kept strictly private and used only for appointment verification.
            </span>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================================
     PATIENT FAQS SECTION
     ======================================================================== -->
<section class="py-5 bg-white border-top" id="faq">
  <div class="container py-4">
    
    <div class="text-center mb-5">
      <div class="section-label">
        <i data-lucide="help-circle"></i>
        <span>QUESTIONS &amp; ANSWERS</span>
      </div>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p class="section-desc">
        Common inquiries from patients regarding consultation serials, reports, and chamber visiting protocols.
      </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-9">
        
        <div class="accordion faq-accordion" id="doctorFaqAccordion">
          
          <!-- Q1 -->
          <div class="accordion-item">
            <h3 class="accordion-header" id="headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                How can I book an appointment serial with Dr. Mahfuzur Rahman?
              </button>
            </h3>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#doctorFaqAccordion">
              <div class="accordion-body">
                You can submit an online request using the appointment form above, message our dedicated WhatsApp serial number (<a href="https://wa.me/8801711002233" target="_blank" class="fw-semibold text-teal">+880 1711-002233</a>), or call the specific chamber serial hotline directly during daytime reception hours.
              </div>
            </div>
          </div>

          <!-- Q2 -->
          <div class="accordion-item">
            <h3 class="accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Which chamber should I choose if I live outside Dhanmondi?
              </button>
            </h3>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#doctorFaqAccordion">
              <div class="accordion-body">
                If you are travelling from Gazipur, Tongi, or the northern parts of Dhaka, our <strong>Medinova Medical Services</strong> chamber in Uttara Sector 10 (Saturday, Monday &amp; Wednesday afternoons) is most convenient. For patients in Old Dhaka, Mirpur, or central Dhaka, <strong>Popular Diagnostic</strong> or <strong>Labaid Hospital</strong> in Dhanmondi is recommended.
              </div>
            </div>
          </div>

          <!-- Q3 -->
          <div class="accordion-item">
            <h3 class="accordion-header" id="headingThree">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                What documents should I bring to my consultation?
              </button>
            </h3>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#doctorFaqAccordion">
              <div class="accordion-body">
                Please bring all previous prescriptions, ECG strips, Echocardiogram reports, blood test results (lipid profile, blood sugar, kidney function), and any discharge summaries if you were previously hospitalized. Having your current medication list arranged helps Dr. Rahman optimize your care safely.
              </div>
            </div>
          </div>

          <!-- Q4 -->
          <div class="accordion-item">
            <h3 class="accordion-header" id="headingFour">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                What is the follow-up consultation fee policy?
              </button>
            </h3>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#doctorFaqAccordion">
              <div class="accordion-body">
                Patients visiting within 30 days of their initial consultation receive the reduced follow-up rate (৳800 at Popular, ৳1,000 at Labaid, ৳700 at Medinova). Please bring your original fee payment voucher to avail this rate at the reception desk.
              </div>
            </div>
          </div>

          <!-- Q5 -->
          <div class="accordion-item">
            <h3 class="accordion-header" id="headingFive">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                Does Dr. Mahfuzur Rahman visit chambers on Fridays?
              </button>
            </h3>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#doctorFaqAccordion">
              <div class="accordion-body">
                Routine OPD chambers are closed on Fridays. Friday is reserved for admitted hospital in-patient rounds and acute clinical emergencies only. In case of an emergency, please visit the emergency room at Labaid Hospital or the nearest coronary care unit.
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
