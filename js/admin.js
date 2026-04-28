/**
 * Aspire Solution — Admin Panel JS
 */
document.addEventListener('DOMContentLoaded', () => {

  /* Mobile sidebar toggle */
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  sidebarToggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
  });

  /* Auto-hide alerts after 4 seconds */
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(a => {
    setTimeout(() => {
      a.style.opacity = '0';
      a.style.transform = 'translateY(-10px)';
      a.style.transition = 'opacity .4s, transform .4s';
      setTimeout(() => a.remove(), 400);
    }, 4000);
  });

  /* Status badge color sync on table selects */
  document.querySelectorAll('.status-select').forEach(sel => {
    const colorMap = {
      'new':       '#e0f2fe',
      'contacted': '#fef3c7',
      'closed':    '#dcfce7',
    };
    sel.addEventListener('change', function() {
      this.style.background = colorMap[this.value] || '';
    });
    sel.style.background = colorMap[sel.value] || '';
  });

  /* Confirm delete */
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

});
