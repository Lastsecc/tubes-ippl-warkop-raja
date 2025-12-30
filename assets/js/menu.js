// tampilkan notifikasi kalau ada session pesan
if (typeof notif !== "undefined" && notif) {
  Swal.fire({
    icon: notif.type,
    title: notif.text,
    showConfirmButton: false,
    timer: 2000
  });
}

// konfirmasi sebelum hapus
function confirmHapus(e, id) {
  e.preventDefault();
  Swal.fire({
    title: "Yakin mau hapus menu ini?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Ya, hapus!",
    cancelButtonText: "Batal"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "?hapus=" + id;
    }
  });
  return false;
}
