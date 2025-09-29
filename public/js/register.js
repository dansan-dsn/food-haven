document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("registerForm");
  const emailInput = document.getElementById("email");
  const fullNameInput = document.getElementById("fullName");
  const passwordInput = document.getElementById("password");
  const submitBtn = document.getElementById("submitBtn");
  const serverErrorDiv = document.getElementById("serverError");

  // Error message elements
  const emailError = document.getElementById("emailError");
  const fullNameError = document.getElementById("fullNameError");
  const passwordError = document.getElementById("passwordError");

  function clearError(input, errorDiv) {
    input.classList.remove("border-red-500", "focus:ring-red-500");
    input.classList.add("border-gray-300", "focus:ring-blue-500");
    errorDiv.classList.add("hidden");
    errorDiv.textContent = "";
  }

  function showError(input, errorDiv, message) {
    input.classList.remove("border-gray-300", "focus:ring-blue-500");
    input.classList.add("border-red-500", "focus:ring-red-500");
    errorDiv.classList.remove("hidden");
    errorDiv.textContent = message;
  }

  function clearServerError() {
    serverErrorDiv.classList.add("hidden");
    serverErrorDiv.textContent = "";
  }

  function showServerError(message) {
    serverErrorDiv.classList.remove("hidden");
    serverErrorDiv.textContent = message;
  }

  const validEmail = (email) => {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email.toLowerCase());
  };

  // Form validation
  const validateForm = () => {
    let isValid = true;

    clearError(emailInput, emailError);
    clearError(fullNameInput, fullNameError);
    clearError(passwordInput, passwordError);
    clearServerError();

    if (!emailInput.value.trim()) {
      showError(emailInput, emailError, "Email is required.");
      isValid = false;
    } else if (!validEmail(emailInput.value.trim())) {
      showError(emailInput, emailError, "Invalid email.");
      isValid = false;
    }

    if (!fullNameInput.value.trim()) {
      showError(fullNameInput, fullNameError, "Full name is required.");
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
    submitBtn.textContent = "Signing Up...";

    try {
      const formData = new FormData();
      formData.append("email", emailInput.value.trim());
      formData.append("full_name", fullNameInput.value.trim());
      formData.append("password", passwordInput.value);

      const response = await fetch(window.location.pathname, {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (data.success) {
        showServerError("Registration successful! Redirecting...");
        serverErrorDiv.classList.remove("text-red-500", "bg-red-200");
        serverErrorDiv.classList.add("text-green-500", "bg-green-200");

        setTimeout(() => {
          window.location.href = "login.php";
        }, 1000);
      } else {
        showServerError(data.error || "Registration failed. Please try again.");
      }
    } catch (error) {
      console.error("Error:", error);
      showServerError("An error occurred. Please try again.");
    } finally {
      // Re-enable submit button
      submitBtn.disabled = false;
      submitBtn.textContent = "Sign Up";
    }
  });

  emailInput.addEventListener("input", function () {
    if (emailInput.value.trim() && emailError.textContent) {
      clearError(emailInput, emailError);
    }
  });

  fullNameInput.addEventListener("input", function () {
    if (fullNameInput.value.trim() && fullNameError.textContent) {
      clearError(fullNameInput, fullNameError);
    }
  });

  passwordInput.addEventListener("input", function () {
    if (passwordInput.value && passwordError.textContent) {
      clearError(passwordInput, passwordError);
    }
  });
});
