/**
 * DOCORA — Premium Personal Doctor Profile & Chamber System
 * Brand: DOCORA | Designed & Developed by Webmaker
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Initialize Lucide Icons
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }

  // 2. Sticky Header elevation on scroll
  const header = document.querySelector('.docora-header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 30) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });

  // 3. Mobile Navigation Drawer
  const mobileToggle = document.getElementById('mobileNavToggle');
  const drawerClose = document.getElementById('drawerCloseBtn');
  const drawerBackdrop = document.getElementById('drawerBackdrop');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const drawerLinks = document.querySelectorAll('.drawer-nav a');

  function openDrawer() {
    mobileDrawer.classList.add('active');
    drawerBackdrop.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    mobileDrawer.classList.remove('active');
    drawerBackdrop.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (mobileToggle) mobileToggle.addEventListener('click', openDrawer);
  if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

  drawerLinks.forEach(link => {
    link.addEventListener('click', closeDrawer);
  });

  // 4. GSAP & ScrollTrigger Animations
  if (typeof gsap !== 'undefined') {
    // Check if user prefers reduced motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion) {
      if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
      }

      // Hero Elements Staggered Fade Up
      const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

      heroTl.from('.hero-badge-wrap', { opacity: 0, y: 20, duration: 0.6, delay: 0.2 })
            .from('.hero-title', { opacity: 0, y: 30, duration: 0.8 }, '-=0.4')
            .from('.hero-doctor-name', { opacity: 0, y: 25, duration: 0.7 }, '-=0.5')
            .from('.hero-designation', { opacity: 0, y: 20, duration: 0.6 }, '-=0.5')
            .from('.hero-intro-text', { opacity: 0, y: 20, duration: 0.6 }, '-=0.4')
            .from('.hero-pill', { opacity: 0, y: 15, stagger: 0.08, duration: 0.5 }, '-=0.4')
            .from('.hero-action-group', { opacity: 0, y: 20, duration: 0.6 }, '-=0.3')
            .from('.hero-portrait-card', { opacity: 0, scale: 0.94, duration: 1, ease: 'power2.out' }, '-=0.9')
            .from('.floating-badge', { opacity: 0, scale: 0.8, stagger: 0.2, duration: 0.7, ease: 'back.out(1.7)' }, '-=0.5');

      // Scroll Trigger Animations for sections
      if (typeof ScrollTrigger !== 'undefined') {
        // Highlight stats counter
        const counters = document.querySelectorAll('.counter-val');
        counters.forEach(counter => {
          const target = parseInt(counter.getAttribute('data-target') || '0', 10);
          ScrollTrigger.create({
            trigger: counter,
            start: 'top 88%',
            once: true,
            onEnter: () => {
              gsap.to(counter, {
                innerText: target,
                duration: 1.8,
                snap: { innerText: 1 },
                ease: 'power2.out'
              });
            }
          });
        });

        // Chamber cards reveal
        gsap.utils.toArray('.chamber-card').forEach((card, i) => {
          gsap.from(card, {
            scrollTrigger: {
              trigger: card,
              start: 'top 85%',
              once: true
            },
            opacity: 0,
            y: 40,
            duration: 0.7,
            delay: i * 0.15,
            ease: 'power2.out'
          });
        });

        // Specialty cards reveal
        gsap.utils.toArray('.specialty-card').forEach((card, i) => {
          gsap.from(card, {
            scrollTrigger: {
              trigger: card,
              start: 'top 88%',
              once: true
            },
            opacity: 0,
            y: 30,
            duration: 0.6,
            delay: i * 0.1,
            ease: 'power2.out'
          });
        });

        // Timeline items
        gsap.utils.toArray('.timeline-card').forEach((item, i) => {
          gsap.from(item, {
            scrollTrigger: {
              trigger: item,
              start: 'top 88%',
              once: true
            },
            opacity: 0,
            x: i % 2 === 0 ? -25 : 25,
            duration: 0.6,
            ease: 'power2.out'
          });
        });

        // Schedule cards
        gsap.utils.toArray('.schedule-day-card').forEach((card, i) => {
          gsap.from(card, {
            scrollTrigger: {
              trigger: card,
              start: 'top 90%',
              once: true
            },
            opacity: 0,
            y: 20,
            duration: 0.5,
            delay: i * 0.08,
            ease: 'power2.out'
          });
        });
      }
    }
  }

  // 5. Weekly Schedule Day / Chamber Filter Tabs
  const scheduleTabs = document.querySelectorAll('.schedule-tab-btn');
  const scheduleCards = document.querySelectorAll('.schedule-day-card');

  scheduleTabs.forEach(btn => {
    btn.addEventListener('click', () => {
      scheduleTabs.forEach(t => t.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      scheduleCards.forEach(card => {
        if (filter === 'all') {
          card.style.display = 'flex';
        } else if (filter === 'popular') {
          if (card.getAttribute('data-chambers')?.includes('popular')) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        } else if (filter === 'labaid') {
          if (card.getAttribute('data-chambers')?.includes('labaid')) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        } else if (filter === 'medinova') {
          if (card.getAttribute('data-chambers')?.includes('medinova')) {
            card.style.display = 'flex';
          } else {
            card.style.display = 'none';
          }
        }
      });
    });
  });

  // 6. Chamber Selection in Appointment Form
  const chamberCards = document.querySelectorAll('.chamber-selection-card');
  const chamberSelectInput = document.getElementById('appointmentChamberSelect');

  chamberCards.forEach(card => {
    card.addEventListener('click', () => {
      chamberCards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      const val = card.getAttribute('data-value');
      if (chamberSelectInput) {
        chamberSelectInput.value = val;
      }
    });
  });

  if (chamberSelectInput) {
    chamberSelectInput.addEventListener('change', (e) => {
      chamberCards.forEach(card => {
        if (card.getAttribute('data-value') === e.target.value) {
          card.classList.add('selected');
        } else {
          card.classList.remove('selected');
        }
      });
    });
  }

  // 7. Appointment Form Submission Handler
  const appointmentForm = document.getElementById('appointmentRequestForm');
  if (appointmentForm) {
    appointmentForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const name = document.getElementById('patientName')?.value.trim();
      const phone = document.getElementById('patientPhone')?.value.trim();
      const chamber = document.getElementById('appointmentChamberSelect')?.value;
      const date = document.getElementById('preferredDate')?.value;
      const session = document.getElementById('preferredSession')?.value;
      const message = document.getElementById('patientMessage')?.value.trim();

      // Basic Validation
      if (!name || !phone || !chamber || !date) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'warning',
            title: 'Please Complete Required Fields',
            text: 'Patient Name, Mobile Number, Chamber, and Preferred Date are required.',
            confirmButtonColor: '#159C9A'
          });
        } else {
          alert('Please fill out all required fields.');
        }
        return;
      }

      // Bangladeshi Phone Number validation check
      const bdPhoneRegex = /^(?:\+88|88)?01[3-9]\d{8}$/;
      const cleanPhone = phone.replace(/[\s-]/g, '');
      if (!bdPhoneRegex.test(cleanPhone)) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'info',
            title: 'Mobile Number Note',
            text: 'Please enter a valid 11-digit mobile number (e.g., 017XXXXXXXX or +8801XXXXXXXXX).',
            confirmButtonColor: '#159C9A'
          });
        }
      }

      // Generate Demo Reference ID
      const refId = 'DOC-' + Math.floor(100000 + Math.random() * 900000);

      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Appointment Request Received!',
          html: `
            <div class="text-start p-2">
              <p class="mb-2">Thank you, <strong>${name}</strong>.</p>
              <div class="p-3 bg-light rounded-3 mb-3 border">
                <div class="small text-muted mb-1">Appointment Reference ID:</div>
                <div class="h5 text-primary mb-2 font-monospace fw-bold">${refId}</div>
                <div class="small text-muted"><strong>Chamber:</strong> ${chamber}</div>
                <div class="small text-muted"><strong>Preferred Date:</strong> ${date} (${session || 'General'})</div>
                <div class="small text-muted"><strong>Status:</strong> <span class="badge bg-warning text-dark">Pending Chamber Confirmation</span></div>
              </div>
              <p class="small text-muted mb-0">
                <i class="text-danger">* Note:</i> An appointment request is <strong>not confirmed</strong> automatically. The chamber coordinator will call your mobile number <strong>${phone}</strong> shortly to verify availability and confirm your serial.
              </p>
            </div>
          `,
          confirmButtonText: 'Great, Thank You',
          confirmButtonColor: '#159C9A',
          showCancelButton: true,
          cancelButtonText: 'Open in WhatsApp',
          cancelButtonColor: '#25D366'
        }).then((result) => {
          if (result.dismiss === Swal.DismissReason.cancel) {
            // User chose WhatsApp
            openWhatsAppBooking(name, phone, chamber, date, session, message, refId);
          }
          appointmentForm.reset();
        });
      } else {
        alert(`Request received! Reference ID: ${refId}. The chamber coordinator will call you to confirm.`);
        appointmentForm.reset();
      }
    });
  }

  // 8. Direct WhatsApp Booking Pre-filler
  function openWhatsAppBooking(name, phone, chamber, date, session, message, refId) {
    const doctorPhone = '8801711002233'; // Demo chamber coordinator phone
    const text = `Assalamu Alaikum, I would like to request an appointment with Dr. Mahfuzur Rahman.\n\n` +
                 `*Ref ID:* ${refId || 'Direct-Request'}\n` +
                 `*Patient Name:* ${name || 'Patient'}\n` +
                 `*Patient Phone:* ${phone || ''}\n` +
                 `*Preferred Chamber:* ${chamber || 'Popular Diagnostic Centre, Dhanmondi'}\n` +
                 `*Preferred Date:* ${date || 'Next Available'}\n` +
                 `*Preferred Session:* ${session || 'Evening'}\n` +
                 (message ? `*Notes:* ${message}\n\n` : '\n') +
                 `Please inform me of the serial and timing. Thank you.`;
    
    const url = `https://wa.me/${doctorPhone}?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank');
  }

  // Quick WhatsApp buttons in Chamber cards
  const chamberWhatsAppBtns = document.querySelectorAll('.btn-chamber-wa');
  chamberWhatsAppBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const chamberName = btn.getAttribute('data-chamber') || 'Preferred Chamber';
      const text = `Assalamu Alaikum, I would like to inquire about Dr. Mahfuzur Rahman's visiting serial at *${chamberName}*. Please let me know the available dates and serial procedure.`;
      const url = `https://wa.me/8801711002233?text=${encodeURIComponent(text)}`;
      window.open(url, '_blank');
    });
  });

  // Re-trigger icon render for dynamically generated elements
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
});
