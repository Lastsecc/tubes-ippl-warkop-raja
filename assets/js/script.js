function tambahRow() {
  let table = document.getElementById("menuTable");
  let newRow = table.rows[1].cloneNode(true);
  table.appendChild(newRow);
}

function hapusRow(btn) {
  let row = btn.parentNode.parentNode;
  row.parentNode.removeChild(row);
}
