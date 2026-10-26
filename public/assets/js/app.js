const form      = document.getElementById('bookingForm');

if (form) {
  const slotGrid  = document.getElementById('slotGrid');
  const slotError = document.getElementById('slotError');
  const success   = document.getElementById('successAlert');
  const sessionEl = document.getElementById('session');

  // Dummy data. Later this comes from the server.
  function makeSlots(fromMin, toMin) {
    const out = [];
    for (let m = fromMin; m <= toMin; m += 15) {
      out.push(String(Math.floor(m / 60)).padStart(2, '0') + ':' + String(m % 60).padStart(2, '0'));
    }
    return out;
  }
  const SESSIONS = {
    morning:   makeSlots(9 * 60, 11 * 60 + 45),    // 09:00 - 11:45
    afternoon: makeSlots(14 * 60, 16 * 60 + 45),   // 14:00 - 16:45
  };
  const BOOKED = ['09:00', '10:15', '14:30'];

  function renderSlots() {
    const times = SESSIONS[sessionEl.value] || [];
    slotGrid.innerHTML = times.map((t, i) => {
      const booked = BOOKED.includes(t);
      return `<input type="radio" class="btn-check" name="slot" id="slot${i}" value="${t}" ${booked ? 'disabled' : ''}>
              <label class="slot-label" for="slot${i}">${t}</label>`;
    }).join('');
    slotError.classList.add('d-none');
  }

  const slotSelected = () => !!form.querySelector('input[name="slot"]:checked');

  sessionEl.addEventListener('change', renderSlots);
  slotGrid.addEventListener('change', () => slotError.classList.add('d-none'));
  renderSlots();

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    e.stopPropagation();
    success.classList.add('d-none');

    const slotOk = slotSelected();
    slotError.classList.toggle('d-none', slotOk);
    form.classList.add('was-validated');

    if (!form.checkValidity() || !slotOk) {
      (form.querySelector(':invalid') || slotGrid).scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    success.classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    // later: post to the server and go to the verify page
  });
}

// ---------- Staff / admin login ----------
const loginForm = document.getElementById('loginForm');

if (loginForm) {
  const loginSuccess = document.getElementById('loginSuccess');
  const loginError   = document.getElementById('loginError');
  const pwInput      = document.getElementById('password');
  const pwToggle     = document.getElementById('togglePassword');
  const pwIcon       = document.getElementById('togglePasswordIcon');

  // show / hide password
  pwToggle.addEventListener('click', () => {
    const show = pwInput.type === 'password';
    pwInput.type = show ? 'text' : 'password';
    pwIcon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    pwToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });

  loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    e.stopPropagation();
    loginSuccess.classList.add('d-none');
    loginError.classList.add('d-none');
    loginForm.classList.add('was-validated');

    if (!loginForm.checkValidity()) {
      loginForm.querySelector(':invalid').focus();
      return;
    }

    loginSuccess.classList.remove('d-none');
    // later: post to the server; on failure show #loginError, on success go to the queue page
  });
}