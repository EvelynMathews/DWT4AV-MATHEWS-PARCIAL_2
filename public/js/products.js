document.addEventListener('DOMContentLoaded', () => {
  const grid = document.getElementById('gridProductos');
  const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
  const VALID = new Set(['all','collares','brazaletes','aros','anillos','edicion-limitada','limitada','destacados']);

  function applyCategoryFilter(category) {
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('.product-card'));
    cards.forEach(card => {
      const col = card.closest('.col');
      if (!col) return;
      const cat = (card.dataset.categoria || '').toLowerCase().trim();
      col.classList.toggle('d-none', !(category === 'all' || cat === category));
    });
  }

  function setActiveAndFilter(category) {
    filterButtons.forEach(b => b.classList.remove('active'));
    const btn = document.querySelector(`[data-filter="${category}"]`);
    if (btn) btn.classList.add('active');
    applyCategoryFilter(category);
  }

  function applyFromHash() {
    const raw = (location.hash || '').replace('#','').trim().toLowerCase();
    const cat = VALID.has(raw) ? raw : 'all';
    setActiveAndFilter(cat);
  }

  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => setActiveAndFilter(btn.dataset.filter));
  });

  applyFromHash();
  window.addEventListener('hashchange', applyFromHash);

  document.addEventListener('click', (evt) => {
    const card = evt.target.closest('.product-card');
    if (!card) return;
    if (evt.target.closest('a,button,input,select,label,textarea')) return;

    const productId = card.dataset.productId || card.dataset.id;
    if (productId) {
      window.location.href = `/product/${productId}`;
    }
  });
});
