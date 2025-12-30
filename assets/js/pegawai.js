function tambahRow() {
  let table = document.getElementById("menuTable").getElementsByTagName("tbody")[0];
  if (table.rows.length === 0) return;

  let newRow = table.rows[0].cloneNode(true);
  newRow.querySelectorAll("td").forEach((cell, i) => {
    if (i < cell.parentNode.children.length - 1) cell.textContent = "";
  });
  table.appendChild(newRow);
}

function confirmHapus(event) {
  event.preventDefault();
  const url = event.currentTarget.getAttribute("href");
  Swal.fire({
    title: "Yakin hapus data ini?",
    text: "Data pegawai akan dihapus permanen!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Ya, hapus!",
    cancelButtonText: "Batal"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  if (notif === "success_add") {
    Swal.fire("Berhasil!", "Pegawai berhasil ditambahkan!", "success");
  } else if (notif === "error_add") {
    Swal.fire("Gagal!", "Gagal menambahkan pegawai!", "error");
  } else if (notif === "success_delete") {
    Swal.fire("Dihapus!", "Data pegawai berhasil dihapus!", "success");
  } else if (notif === "error_delete") {
    Swal.fire("Gagal!", "Data gagal dihapus!", "error");
  }
});
