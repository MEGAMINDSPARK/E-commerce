// Lightweight client-side validation helper for numeric donations.
document.querySelectorAll('.donation-amount').forEach((input) => {
  input.addEventListener('input', () => {
    if (Number(input.value) < 1) input.setCustomValidity('Donation must be at least 1.');
    else input.setCustomValidity('');
  });
});
