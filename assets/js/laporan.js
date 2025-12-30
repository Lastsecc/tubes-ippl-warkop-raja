function cetakLaporan() {
  Swal.fire({
    title: "Cetak Laporan?",
    text: "Laporan ini akan dibuka dalam mode cetak PDF.",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#aaa",
    confirmButtonText: "Ya, Cetak!"
  }).then((result) => {
    if (result.isConfirmed) {
      window.print();
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const pieCtx = document.getElementById('pieChart').getContext('2d');
  const barCtx = document.getElementById('barChart').getContext('2d');
  let pieChart, barChart;

  async function loadData(tanggal='', bulan='', tahun='') {
    const res = await fetch(`../admin/get_data_laporan.php?tanggal=${tanggal}&bulan=${bulan}&tahun=${tahun}`);
    const data = await res.json();

    // === PIE CHART ===
    const kategoriLabels = Object.keys(data.kategori);
    const kategoriValues = Object.values(data.kategori);
    if (pieChart) pieChart.destroy();
    pieChart = new Chart(pieCtx, {
      type: 'pie',
      data: {
        labels: kategoriLabels,
        datasets: [{
          data: kategoriValues,
          backgroundColor: ['#ff4d4d', '#4d79ff', '#ffd24d']
        }]
      }
    });

    // === BAR CHART ===
    const harianLabels = data.harian.map(d => d.tgl);
    const harianValues = data.harian.map(d => d.total);
    if (barChart) barChart.destroy();
    barChart = new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: harianLabels,
        datasets: [{
          label: 'Total Penjualan',
          data: harianValues,
          backgroundColor: '#4d79ff'
        }]
      },
      options: {
        scales: { y: { beginAtZero: true } }
      }
    });
  }

  // load awal
  loadData();

  // filter handler
  document.getElementById("filterBtn").addEventListener("click", () => {
    const tanggal = document.getElementById("tanggal").value;
    const bulan = document.getElementById("bulan").value;
    const tahun = document.getElementById("tahun").value;
    loadData(tanggal, bulan, tahun);
  });
});
