const form = document.getElementById("bookingForm");

if (form) {
  const slotGrid = document.getElementById("slotGrid");
  const slotError = document.getElementById("slotError");
  const success = document.getElementById("successAlert");
  const sessionEl = document.getElementById("session");

  const dateEl = document.getElementById("date");
  const slotMsg = document.getElementById("slotMessage");
  const dentistId = document.getElementById("dentistId").value;
  const errorEl = document.getElementById("errorAlert");
  let requestNumber = 0;

  const otpPanel = document.getElementById("otpPanel");
  const otpCode = document.getElementById("otpCode");
  const otpMsg = document.getElementById("otpMsg");
  let pendingToken = null;

  document.getElementById("otpConfirm").addEventListener("click", () => {
    otpMsg.textContent = "";
    fetch(otpPanel.dataset.verifyUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ token: pendingToken, code: otpCode.value.trim() }),
    })
      .then((r) => r.json().then((data) => ({ ok: r.ok, data })))
      .then((res) => {
        if (res.ok) {
          otpPanel.classList.add("d-none");
          success.replaceChildren();
          success.append("Booking confirmed. ");
          const a = document.createElement("a");
          a.href = res.data.booking_url;
          a.textContent = "Open your appointment page";
          a.className = "alert-link";
          success.append(a);
          success.classList.remove("d-none");
          loadSlots();
        } else {
          otpMsg.textContent = res.data.error || "Could not confirm.";
        }
      })
      .catch(() => (otpMsg.textContent = "Could not reach the server."));
  });

  function renderSlots(free, booked) {
    const all = [
      ...free.map((t) => ({ t: t, taken: false })),
      ...booked.map((t) => ({ t: t, taken: true })),
    ].sort((a, b) => a.t.localeCompare(b.t));

    slotGrid.innerHTML = all
      .map(
        (s, i) =>
          `<input type="radio" class="btn-check" name="slot" id="slot${i}" value="${s.t}"${s.taken ? " disabled" : ""}>
       <label class="slot-label${s.taken ? " slot-booked" : ""}" for="slot${i}">${s.t}</label>`,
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
        if (thisRequest !== requestNumber) return;
        if (!result.ok) {
          slotMsg.textContent =
            result.data.error || "Could not load the times.";
          return;
        }
        if (result.data.slots.length === 0 && result.data.booked.length === 0) {
          slotMsg.textContent = "No times available for this session.";
          return;
        }
        slotMsg.textContent = "";
        renderSlots(result.data.slots, result.data.booked);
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

  slotGrid.addEventListener("change", () => slotError.classList.add("d-none"));

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    e.stopPropagation();
    success.classList.add("d-none");
    errorEl.classList.add("d-none");

    const isWalkin = form.dataset.walkin === "1";
    const slotOk = isWalkin || slotSelected();
    slotError.classList.toggle("d-none", slotOk);
    form.classList.add("was-validated");

    if (!form.checkValidity() || !slotOk) {
      (form.querySelector(":invalid") || slotGrid).scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
      return;
    }
    // Details to send to the booking endpoint
    const body = {
      dentist_id: Number(dentistId),
      date: dateEl.value,
      session: sessionEl.value,
      time_slot: isWalkin
        ? ""
        : form.querySelector('input[name="slot"]:checked').value,
      name: document.getElementById("name").value.trim(),
      phone: document.getElementById("phone").value.trim(),
      email: document.getElementById("email").value.trim(),
      nic: document.getElementById("nic").value.trim(),
    };
    const titleEl = document.getElementById("title"); // only if you added a title field
    if (titleEl) body.title = titleEl.value;

    // Stop a double click while the request is running
    const button = form.querySelector('button[type="submit"]');
    const buttonText = button.textContent;
    button.disabled = true;
    button.textContent = "Booking...";

    fetch(form.dataset.bookUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body),
    })
      .then((response) =>
        response.json().then((data) => ({ ok: response.ok, data })),
      )
      .then((result) => {
        if (result.ok && result.data.status === "booked") {
          // Walk-in: already booked, no code needed
          success.textContent =
            "Walk-in booking " +
            result.data.reference +
            " is saved. Check the patient in from the queue page.";
          success.classList.remove("d-none");
          otpPanel.classList.add("d-none");
          form.reset();
          form.classList.remove("was-validated");
        } else if (result.ok) {
          pendingToken = result.data.verify_token;
          success.textContent =
            "Booking " +
            result.data.reference +
            " is held for you. Enter the code we emailed you to confirm it.";
          success.classList.remove("d-none");
          otpPanel.classList.remove("d-none");
          form.reset();
          form.classList.remove("was-validated");
        } else {
          // 400, 404, 409 or 500: show the message from the endpoint
          errorEl.textContent =
            result.data.error || "Could not save the booking.";
          errorEl.classList.remove("d-none");
        }
        loadSlots(); // refresh the times, so a booked or taken time disappears
        window.scrollTo({ top: 0, behavior: "smooth" });
      })
      .catch(() => {
        errorEl.textContent = "Could not reach the server. Please try again.";
        errorEl.classList.remove("d-none");
        window.scrollTo({ top: 0, behavior: "smooth" });
      })
      .finally(() => {
        button.disabled = false;
        button.textContent = buttonText;
      });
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
