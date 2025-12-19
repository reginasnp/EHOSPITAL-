// If you want, you can add smooth scrolling...

// Currently no chat open/close logic as only icon is shown.
// You can extend this for live chat pop-up modal or external chat.

document.querySelectorAll('.nav-link, .btn-login').forEach(el => {
  el.addEventListener('click', e => {
    e.preventDefault();
    const targetId = e.target.getAttribute('href').substring(1);
    const target = document.getElementById(targetId);
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    } else if (targetId === 'login') {
      alert('Login functionality - implement separately');
    }
  });
});

// Live chat placeholder
document.getElementById('live-chat-btn').addEventListener('click', () => {
  alert('Live chat coming soon!');
});

// Progress bar animation on scroll (optional)
window.addEventListener('scroll', () => {
  document.querySelectorAll('.progress-bar-fill').forEach(bar => {
    bar.style.width = bar.style.width; // trigger repaint or add animation logic here
  });
});

document.addEventListener('DOMContentLoaded', () => {
  console.log("✅ script.js loaded");

  const patientPanel = document.getElementById('patient-login');
  const staffPortal = document.getElementById('staff-portal');
  const showStaffBtn = document.getElementById('show-staff');
  const backPatientBtn = document.getElementById('back-to-patient');
  const showRegisterBtn = document.getElementById('show-register');
  const backToLoginBtn = document.getElementById('back-to-login');
  const registerPanel = document.getElementById('register-panel');
  const roleBtns = document.querySelectorAll('.role-btn');
  const doctorForm = document.getElementById('doctor-form');
  const adminForm = document.getElementById('admin-form');

  if (!patientPanel) return;

  // Switch to Staff portal
  showStaffBtn.addEventListener('click', () => {
    patientPanel.classList.remove('active');
    staffPortal.classList.add('active');
  });

  // Back to patient login
  backPatientBtn.addEventListener('click', () => {
    staffPortal.classList.remove('active');
    patientPanel.classList.add('active');
  });

  // Show register panel
  showRegisterBtn.addEventListener('click', () => {
    patientPanel.classList.remove('active');
    registerPanel.classList.add('active');
  });

  // Back to login
  backToLoginBtn.addEventListener('click', () => {
    registerPanel.classList.remove('active');
    patientPanel.classList.add('active');
  });

  // Role toggle (doctor/admin)
  roleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      roleBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      if (btn.dataset.role === 'doctor') {
        doctorForm.classList.add('active');
        adminForm.classList.remove('active');
      } else {
        adminForm.classList.add('active');
        doctorForm.classList.remove('active');
      }
    });
  });
});

