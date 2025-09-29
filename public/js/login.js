document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");
  const emailInput = document.getElementById("email");
  const passwordInput = document.getElementById("password");
  const submitBtn = document.getElementById("submitBtn");
  const serverErrorDiv = document.getElementById("serverError");

  const emailError = document.getElementById("emailError");
  const passwordError = document.getElementById("passwordError");

  //   clear error styling
  const clearError = (input, errorDiv) => {
    input.classList.remove("border-red-500", "focus:ring-red-500");
    input.classList.add("border-gray-300", "focus:ring-blue-500");
    errorDiv.classList.add("hidden");
    errorDiv.textContent = "";
  };

  const showError = (input, errorDiv, message) => {
    input.classList.add("border-red-500", "focus:ring-red-500");
    input.classList.remove("border-gray-300", "focus:ring-blue-500");
    errorDiv.classList.remove("hidden");
    errorDiv.textContent = message;
  };

  const clearServerError = () => {
    serverErrorDiv.classList.add("hidden");
    serverErrorDiv.textContent = "";
  };

  const showServerError = (message) => {
    serverErrorDiv.classList.remove("hidden");
    serverErrorDiv.textContent = message;
  };

  const validEmail = (email) => {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email.toLowerCase());
  };

  //   validate the form
  const validateForm = () => {
    let isValid = true;

    clearError(emailInput, emailError);
    clearError(passwordInput, passwordError);
    clearServerError();

    if (!emailInput.value.trim()) {
      showError(emailInput, emailError, "Email is required");
      isValid = false;
    } else if (!validEmail(emailInput.value.trim())) {
      showError(emailInput, emailError, "Invalid email.");
      isValid = false;
    }

    if (!passwordInput.value) {
      showError(passwordInput, passwordError, "Password is required.");
      isValid = false;
    } else if (passwordInput.value.length < 6) {
      showError(passwordInput, passwordError, "Password too short.");
      isValid = false;
    }

    return isValid;
  };

  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    if (!validateForm()) {
      console.log("Validation failed");
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = "Logging in...";

    try {
      const formData = new FormData();
      formData.append("email", emailInput.value.trim());
      formData.append("password", passwordInput.value);

      const response = await fetch(window.location.pathname, {
        method: "POST",
        body: formData,
      });

      const data = await response.json();
      if (data.success) {
        showServerError("Logged In successfull!");
        serverErrorDiv.classList.remove("text-red-500", "bg-red-200");
        serverErrorDiv.classList.add("text-green-500", "bg-green-200");

        setTimeout(() => {
          window.location.href = "index.php";
        }, 1000);
      } else {
        showServerError("An error occured. Please try again");
      }
    } catch (err) {
      console.error("Error:", error);
      showServerError("An error occurred. Please try again.");
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = "Log In";
    }
  });

  emailInput.addEventListener("input", function () {
    if (emailInput.value.trim() && emailError.textContent) {
      clearError(emailInput, emailError);
    }
  });

  passwordInput.addEventListener("input", function () {
    if (passwordInput.value && passwordError.textContent) {
      clearError(passwordInput, passwordError);
    }
  });
});
