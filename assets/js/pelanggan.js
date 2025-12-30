document.addEventListener("DOMContentLoaded", () => {
  if (typeof notif !== "undefined" && notif !== "") {
    Swal.fire({
      title: 'Sukses!',
      text: notif,
      icon: 'success',
      confirmButtonText: 'OK',
      confirmButtonColor: '#3085d6',
      timer: 2000
    }).then(() => {
      window.location.href = "pelanggan.php";
    });
  }
});

function confirmHapus(e) {
  e.preventDefault();
  const url = e.target.href;
  Swal.fire({
    title: 'Yakin hapus?',
    text: "Data ini akan dihapus permanen!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#aaa',
    confirmButtonText: 'Ya, hapus!'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}
