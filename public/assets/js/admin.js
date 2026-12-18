/**
 * Admin Dashboard Interactions: Sidebar, Image Preview, Color Picker, AJAX Toggles & Reorder
 */
document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) {
    window.lucide.createIcons();
  }

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // 1. Sidebar collapse (desktop) & mobile drawer
  const shell = document.getElementById('admin-shell');
  const collapseBtn = document.getElementById('sidebar-collapse-btn');
  const mobileBtn = document.getElementById('mobile-sidebar-btn');
  const sidebar = document.getElementById('admin-sidebar');
  const backdrop = document.getElementById('sidebar-backdrop');

  if (shell && collapseBtn) {
    try {
      if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
        shell.classList.add('is-collapsed');
      }
    } catch (e) {}

    collapseBtn.addEventListener('click', () => {
      shell.classList.toggle('is-collapsed');
      try {
        localStorage.setItem('admin_sidebar_collapsed', shell.classList.contains('is-collapsed') ? '1' : '0');
      } catch (e) {}
    });
  }

  const setMobileSidebar = (open) => {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-mobile-open', open);
    backdrop.classList.toggle('is-open', open);
  };

  if (mobileBtn) mobileBtn.addEventListener('click', () => setMobileSidebar(true));
  if (backdrop) backdrop.addEventListener('click', () => setMobileSidebar(false));

  // 2. Live Image Preview before uploading
  document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
    input.addEventListener('change', () => {
      const targetId = input.getAttribute('data-preview-target');
      const img = targetId ? document.getElementById(targetId) : null;
      const box = targetId ? document.getElementById(targetId + '-box') : null;
      const hint = box ? box.querySelector('.media-empty-hint') : null;

      if (!input.files || !input.files[0] || !img) return;
      const file = input.files[0];
      if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.ico')) return;

      const reader = new FileReader();
      reader.onload = (e) => {
        img.src = e.target.result;
        img.hidden = false;
        if (hint) hint.hidden = true;
      };
      reader.readAsDataURL(file);
    });
  });

  // 3. Live Color Hex Label Updates & Vice City Palette Reset
  document.querySelectorAll('.js-color-input').forEach((picker) => {
    const label = document.getElementById(picker.id + '_val');
    if (label) {
      picker.addEventListener('input', () => {
        label.textContent = picker.value;
      });
    }
  });

  const resetPaletteBtn = document.getElementById('reset-vice-palette');
  if (resetPaletteBtn) {
    const defaults = {
      bg_primary: '#08080c',
      bg_secondary: '#100b20',
      accent_color: '#ff497d',
      accent_secondary: '#38e8ff',
      accent_tertiary: '#ff985c',
      accent_lavender: '#a78bfa',
      text_primary: '#fff1e6',
    };
    resetPaletteBtn.addEventListener('click', () => {
      Object.entries(defaults).forEach(([id, hex]) => {
        const input = document.getElementById(id);
        const label = document.getElementById(id + '_val');
        if (input) input.value = hex;
        if (label) label.textContent = hex;
      });
    });
  }

  // 4. Quick Section Toggle on Dashboard
  document.querySelectorAll('.js-section-toggle').forEach((toggle) => {
    toggle.addEventListener('change', async () => {
      const url = toggle.getAttribute('data-url');
      const id = toggle.getAttribute('data-section-id');
      if (!url || !id) return;

      const body = new URLSearchParams({
        _csrf_token: csrfToken,
        id,
        is_enabled: toggle.checked ? '1' : '0',
      });

      await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body,
      });
    });
  });

  // 5. Project Publish Toggle
  document.querySelectorAll('.js-project-toggle').forEach((toggle) => {
    toggle.addEventListener('change', async () => {
      const url = toggle.getAttribute('data-url');
      const id = toggle.getAttribute('data-id');
      const field = toggle.getAttribute('data-field') || 'is_visible';
      if (!url || !id) return;

      const body = new URLSearchParams({
        _csrf_token: csrfToken,
        id,
        field,
        value: toggle.checked ? '1' : '0',
      });

      await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body,
      });
    });
  });

  // 6. Project Up/Down Reordering
  const sortList = document.getElementById('projects-sort-list');
  if (sortList) {
    const saveOrder = async () => {
      const url = sortList.getAttribute('data-reorder-url');
      const ids = Array.from(sortList.querySelectorAll('.item-row')).map((row) => row.getAttribute('data-id'));
      if (!url) return;

      await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': csrfToken,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ ids }),
      });
    };

    sortList.addEventListener('click', (e) => {
      const upBtn = e.target.closest('.js-move-up');
      const downBtn = e.target.closest('.js-move-down');
      if (!upBtn && !downBtn) return;

      const row = e.target.closest('.item-row');
      if (!row) return;

      if (upBtn && row.previousElementSibling) {
        sortList.insertBefore(row, row.previousElementSibling);
        saveOrder();
      } else if (downBtn && row.nextElementSibling) {
        sortList.insertBefore(row.nextElementSibling, row);
        saveOrder();
      }
    });
  }
});
