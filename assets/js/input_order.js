function cekPelanggan() {
  const select = document.getElementById("id_pelanggan");
  const inputBaru = document.getElementById("pelanggan_baru");
  if (select.value === "baru") {
    inputBaru.style.display = "block";
    inputBaru.required = true;
  } else {
    inputBaru.style.display = "none";
    inputBaru.required = false;
  }
}

function updateHarga(selectEl) {
  const harga = selectEl.options[selectEl.selectedIndex].getAttribute("data-harga");
  const row = selectEl.closest("tr");
  row.querySelector('input[name="harga[]"]').value = harga;
  hitungSubtotal(row.querySelector('input[name="jumlah[]"]'));
}

function hitungSubtotal(inputEl) {
  const row = inputEl.closest("tr");
  const harga = parseFloat(row.querySelector('input[name="harga[]"]').value) || 0;
  const jumlah = parseFloat(inputEl.value) || 0;
  const subtotal = harga * jumlah;
  row.querySelector('input[name="subtotal[]"]').value = subtotal;
  hitungTotal();
}

function hitungTotal() {
  let total = 0;
  document.querySelectorAll('input[name="subtotal[]"]').forEach((el) => {
    total += parseFloat(el.value) || 0;
  });
  document.getElementById("total_harga").textContent = total.toLocaleString("id-ID");
}

function tambahRow() {
  const table = document.getElementById("menuTable");
  const newRow = table.rows[1].cloneNode(true);
  newRow.querySelectorAll("input").forEach((input) => (input.value = ""));
  table.appendChild(newRow);
  showPopup("Menu baru ditambahkan!", "success");
}

function hapusRow(btn) {
  const row = btn.closest("tr");
  const table = document.getElementById("menuTable");
  if (table.rows.length > 2) {
    row.remove();
    hitungTotal();
    showPopup("Baris menu dihapus", "error");
  } else {
    showPopup("Minimal 1 menu harus ada!", "error");
  }
}

function showPopup(message, type) {
  const popup = document.createElement("div");
  popup.textContent = message;
  popup.className = `popup ${type}`;
  document.body.appendChild(popup);
  setTimeout(() => popup.remove(), 2500);
}
