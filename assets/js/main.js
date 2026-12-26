document.addEventListener('DOMContentLoaded', () => {
  // Live booking total estimator on destination detail page
  const travelersInput = document.getElementById('travelers-input');
  const unitPriceEl = document.getElementById('unit-price');
  const totalEstimateEl = document.getElementById('total-estimate');

  if (travelersInput && unitPriceEl && totalEstimateEl) {
    const unitPrice = parseFloat(unitPriceEl.dataset.price || '0');
    const updateTotal = () => {
      const count = Math.max(1, Math.min(20, parseInt(travelersInput.value || '1', 10)));
      const formatted = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 }).format(unitPrice * count);
      totalEstimateEl.textContent = `₹${formatted}`;
    };
    travelersInput.addEventListener('input', updateTotal);
    updateTotal();
  }

  // Client-side password confirmation validation on registration form
  const registerForm = document.getElementById('register-form');
  if (registerForm) {
    registerForm.addEventListener('submit', (event) => {
      const pw = document.getElementById('password')?.value || '';
      const confirmPw = document.getElementById('password_confirm')?.value || '';
      const feedback = document.getElementById('pw-match-feedback');
      if (pw !== confirmPw) {
        event.preventDefault();
        if (feedback) {
          feedback.textContent = 'Passwords do not match.';
          feedback.classList.remove('d-none');
        }
      } else if (feedback) {
        feedback.classList.add('d-none');
      }
    });
  }

  // Auto-submit destination sorting selector for smoother UX
  const sortSelect = document.getElementById('sort-select');
  if (sortSelect && sortSelect.form) {
    sortSelect.addEventListener('change', () => sortSelect.form.submit());
  }
});
