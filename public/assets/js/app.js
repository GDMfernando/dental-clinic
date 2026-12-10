const form = document.getElementById("bookingForm");

if (form) {
  const slotGrid = document.getElementById("slotGrid");
  const slotError = document.getElementById("slotError");
  const success = document.getElementById("successAlert");
  const sessionEl = document.getElementById("session");

  const dateEl = document.getElementById("date");
  const slotMsg = document.getElementById("slotMessage");
  const dentistId = document.getElementById("dentistId").value;
  let requestNumber = 0;

  function renderSlots(times) {
    slotGrid.innerHTML = times
      .map(
        (t, i) =>
          `<input type="radio" class="btn-check" name="slot" id="slot${i}" value="${t}">
       <label class="slot-label" for="slot${i}">${t}</label>`,
      )
      .join("");
    slotError.classList.add("d-none");
  }

  function loadSlots() {
    slotGrid.innerHTML = "";

    if (!dentistId || dentistId === "0") {
      slotMsg.textContent = "No dentist is available right now.";
      return;
    }
    if (!dateEl.value) {
      slotMsg.textContent = "Choose a date to see the free times.";
      return;
    }

    slotMsg.textContent = "Loading times...";
    const thisRequest = ++requestNumber;

    const url =
      slotGrid.dataset.url +
      "?dentist_id=" +
      encodeURIComponent(dentistId) +
      "&date=" +
      encodeURIComponent(dateEl.value) +
      "&session=" +
      encodeURIComponent(sessionEl.value);

    fetch(url)
      .then((response) =>
        response.json().then((data) => ({ ok: response.ok, data })),
      )
      .then((result) => {
        if (thisRequest !== requestNumber) return; // an older reply, ignore it
        if (!result.ok) {
          slotMsg.textContent =
            result.data.error || "Could not load the times.";
          return;
        }
        if (result.data.slots.length === 0) {
          slotMsg.textContent = "No times available for this session.";
          return;
        }
        slotMsg.textContent = "";
        renderSlots(result.data.slots);
      })
      .catch(() => {
        if (thisRequest !== requestNumber) return;
        slotMsg.textContent = "Could not load the times. Please try again.";
      });
  }

  sessionEl.addEventListener("change", loadSlots);
  dateEl.addEventListener("change", loadSlots);
  loadSlots();

  const slotSelected = () => !!form.querySelector('input[name="slot"]:checked');

  sessionEl.addEventListener("change", renderSlots);
  slotGrid.addEventListener("change", () => slotError.classList.add("d-none"));
  renderSlots();

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    e.stopPropagation();
    success.classList.add("d-none");

    const slotOk = slotSelected();
    slotError.classList.toggle("d-none", slotOk);
    form.classList.add("was-validated");

    if (!form.checkValidity() || !slotOk) {
      (form.querySelector(":invalid") || slotGrid).scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
      return;
    }

    success.classList.remove("d-none");
    window.scrollTo({ top: 0, behavior: "smooth" });
    // later: post to the server and go to the verify page
  });
}

// ---------- Staff / admin login ----------
const loginForm = document.getElementById("loginForm");

if (loginForm) {
  const pwInput = document.getElementById("password");
  const pwToggle = document.getElementById("togglePassword");
  const pwIcon = document.getElementById("togglePasswordIcon");

  // show / hide password
  pwToggle.addEventListener("click", () => {
    const show = pwInput.type === "password";
    pwInput.type = show ? "text" : "password";
    pwIcon.className = show ? "bi bi-eye-slash" : "bi bi-eye";
    pwToggle.setAttribute(
      "aria-label",
      show ? "Hide password" : "Show password",
    );
  });

  // Block the submit only when the form is invalid.
  // A valid form is sent to PHP (public/login.php) for the real check.
  loginForm.addEventListener("submit", (e) => {
    if (!loginForm.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
      loginForm.querySelector(":invalid").focus();
    }
    loginForm.classList.add("was-validated");
  });
}
