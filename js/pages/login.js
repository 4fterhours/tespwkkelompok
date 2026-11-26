/* login — interaksi dari ekspor Google Stitch */
function togglePasswordVisibility() {
    const pwdInput = document.getElementById('account-password');
    const pwdIcon = document.getElementById('pwd-icon');
    
    if (pwdInput.type === 'password') {
      pwdInput.type = 'text';
      pwdIcon.textContent = 'visibility_off';
    } else {
      pwdInput.type = 'password';
      pwdIcon.textContent = 'visibility';
    }
  }

  function handleLoginSubmit() {
    const btn = document.getElementById('btn-login-submit');
    const email = document.getElementById('campus-email').value;
    
    if (!email) return;

    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span><span>Memverifikasi Akun...</span>';

    setTimeout(() => {
      btn.disabled = false;
      btn.innerHTML = '<span>Masuk ke Sistem</span><span class="material-symbols-outlined text-[18px]">arrow_forward</span>';
    }, 1200);
  }

function m_togglePasswordVisibility() {
    var pwdInput = document.getElementById('m-campus-password');
    var pwdIcon = document.getElementById('m-pwd-icon');
    if (!pwdInput || !pwdIcon) return;
    
    if (pwdInput.type === 'password') {
      pwdInput.type = 'text';
      pwdIcon.textContent = 'visibility_off';
      pwdIcon.setAttribute('style', "font-variation-settings: 'FILL' 1;");
    } else {
      pwdInput.type = 'password';
      pwdIcon.textContent = 'visibility';
      pwdIcon.removeAttribute('style');
    }
  }

  function m_handleMobileLogin() {
    var btn = document.getElementById('m-btn-login');
    if (!btn) return;
    var originalContent = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<span class="inline-block w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span><span>Memproses...</span>';
    
    setTimeout(function() {
      btn.disabled = false;
      btn.innerHTML = originalContent;
    }, 1500);
  }
