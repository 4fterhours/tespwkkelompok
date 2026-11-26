/* registrasi — interaksi dari ekspor Google Stitch */
(function() {
      const toggle = (btnId, inputId, iconId) => {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!btn || !input || !icon) return;

        btn.addEventListener('click', () => {
          const isPassword = input.getAttribute('type') === 'password';
          input.setAttribute('type', isPassword ? 'text' : 'password');
          icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
      };

      toggle('togglePassword', 'password', 'passwordIcon');
      toggle('toggleConfirmPassword', 'confirmPassword', 'confirmPasswordIcon');
    })();

(function() {
    // Password toggling functionality
    const passwordInput = document.getElementById('m-password');
    const togglePasswordBtn = document.getElementById('m-togglePassword');
    const passwordIcon = document.getElementById('m-passwordIcon');

    const confirmPasswordInput = document.getElementById('m-confirm_password');
    const toggleConfirmPasswordBtn = document.getElementById('m-toggleConfirmPassword');
    const confirmPasswordIcon = document.getElementById('m-confirmPasswordIcon');

    if (togglePasswordBtn && passwordInput && passwordIcon) {
      togglePasswordBtn.addEventListener('click', function() {
        const isPassword = passwordInput.getAttribute('type') === 'm-password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'm-password');
        passwordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
      });
    }

    if (toggleConfirmPasswordBtn && confirmPasswordInput && confirmPasswordIcon) {
      toggleConfirmPasswordBtn.addEventListener('click', function() {
        const isPassword = confirmPasswordInput.getAttribute('type') === 'm-password';
        confirmPasswordInput.setAttribute('type', isPassword ? 'text' : 'm-password');
        confirmPasswordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
      });
    }
  })();
