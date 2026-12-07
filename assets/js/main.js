// Grafik batang ketercapaian indikator mutu (tanpa library eksternal)
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('chartMutu');
  if (!el) return;
  let values = {};
  try { values = JSON.parse(el.dataset.values); } catch (err) { return; }

  Object.entries(values).forEach(([tahun, nilai]) => {
    const col = document.createElement('div');
    col.className = 'bar-col';
    col.innerHTML = `<span class="bar-val">${nilai}%</span>
      <div class="bar" style="height:0" data-h="${nilai}"></div>
      <span class="bar-year">${tahun}</span>`;
    el.appendChild(col);
  });

  requestAnimationFrame(() => {
    el.querySelectorAll('.bar').forEach(b => { b.style.height = b.dataset.h + '%'; });
  });
});
