{{-- Grafik tren dashboard kehadiran (Chart.js). Dipasang sekali per halaman, di luar bagian yang diperbarui otomatis.
     Digambar ulang setelah CMS menukar bagian angka (event admin:live-updated). Tanpa animasi supaya tidak berkedip. --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  (() => {
    let range = 'day';

    const draw = () => {
      const canvas = document.querySelector('[data-attendance-chart]');
      const source = document.querySelector('[data-attendance-trend]');
      if (!window.Chart || !canvas || !source) return;
      const trend = JSON.parse(source.textContent);
      Chart.getChart(canvas)?.destroy();
      const chart = new Chart(canvas, {
        type: 'line',
        data: { labels: trend[range].labels, datasets: [
          { label: 'Pendaftar', data: trend[range].registered, borderColor: '#16256F', backgroundColor: '#16256F', tension: 0.3, pointRadius: 2.5 },
          { label: 'Check-in', data: trend[range].checked_in, borderColor: '#059669', backgroundColor: 'rgba(16,185,129,0.12)', fill: 'origin', tension: 0.3, pointRadius: 2.5 },
        ] },
        options: {
          animation: false, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { ticks: { maxTicksLimit: 9, autoSkip: true } } },
        },
      });
      document.querySelectorAll('[data-range]').forEach((button) => {
        button.setAttribute('aria-pressed', String(button.dataset.range === range));
        button.onclick = () => {
          range = button.dataset.range;
          chart.data.labels = trend[range].labels;
          chart.data.datasets[0].data = trend[range].registered;
          chart.data.datasets[1].data = trend[range].checked_in;
          chart.update();
          document.querySelectorAll('[data-range]').forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
        };
      });
    };

    draw();
    document.addEventListener('admin:live-updated', draw);
  })();
</script>
