// TiketKu - interaksi umum
document.addEventListener('DOMContentLoaded', () => {
  // Konfirmasi aksi berbahaya (form dengan data-confirm)
  document.querySelectorAll('form[data-confirm]').forEach(f => {
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
  });

  // Toggle sidebar (mobile)
  const t = document.getElementById('sidebarToggle');
  if (t) t.addEventListener('click', () => document.querySelector('.sidebar').classList.toggle('show'));

  // DataTables otomatis untuk tabel .datatable
  if (window.DataTable) {
    document.querySelectorAll('table.datatable').forEach(tbl => new DataTable(tbl, {
      pageLength: 25, order: [],
      language: {
        search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ baris', info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Belum ada data', paginate: { first: '«', last: '»', next: '›', previous: '‹' }
      }
    }));
  }

  // Countdown batas pembayaran
  document.querySelectorAll('[data-countdown]').forEach(el => {
    const end = new Date(el.dataset.countdown.replace(' ', 'T')).getTime();
    const tick = () => {
      const s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      el.textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
      if (s <= 0) { clearInterval(iv); el.textContent = '00:00'; if (el.dataset.reload) setTimeout(() => location.reload(), 1500); }
    };
    const iv = setInterval(tick, 1000); tick();
  });

  // Pemilih jumlah tiket di halaman event
  const form = document.getElementById('ticketForm');
  if (form) {
    const fee = parseFloat(form.dataset.fee || 0);
    const fmt = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
    const recalc = () => {
      let sub = 0, qty = 0;
      form.querySelectorAll('input[data-price]').forEach(i => {
        const q = parseInt(i.value || 0); qty += q; sub += q * parseFloat(i.dataset.price);
      });
      document.getElementById('sumQty').textContent = qty;
      document.getElementById('sumSubtotal').textContent = fmt(sub);
      document.getElementById('sumFee').textContent = qty ? fmt(fee) : 'Rp0';
      document.getElementById('sumTotal').textContent = qty ? fmt(sub + fee) : 'Rp0';
      document.getElementById('btnCheckout').disabled = qty === 0;
    };
    form.querySelectorAll('.qty-control').forEach(c => {
      const inp = c.querySelector('input');
      const max = parseInt(inp.max);
      c.querySelector('[data-op="minus"]').addEventListener('click', () => { inp.value = Math.max(0, parseInt(inp.value) - 1); recalc(); });
      c.querySelector('[data-op="plus"]').addEventListener('click', () => { inp.value = Math.min(max, parseInt(inp.value) + 1); recalc(); });
    });
    recalc();
  }

  // Preview poster
  const poster = document.getElementById('posterInput');
  if (poster) poster.addEventListener('change', e => {
    const f = e.target.files[0]; if (!f) return;
    document.getElementById('posterPreview').src = URL.createObjectURL(f);
  });
});
