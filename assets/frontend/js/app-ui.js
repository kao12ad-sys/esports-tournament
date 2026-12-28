// ตารางที่ไม่มีข้อมูลให้บอกผู้ใช้ แทนการเว้นว่าง
document.querySelectorAll('.page-content table.table').forEach(function (table) {
    var body = table.tBodies[0];
    if (!body || body.rows.length || !table.tHead) return;
    var cell = body.insertRow().insertCell();
    cell.colSpan = table.tHead.rows[0].cells.length;
    cell.className = 'ui-empty';
    cell.textContent = 'ยังไม่มีข้อมูล';
});

// ใส่ชื่อคอลัมน์ให้แต่ละช่อง เพื่อให้จอเล็กแสดงตารางเป็นการ์ดได้
document.querySelectorAll('.page-content table.table').forEach(function (table) {
    if (!table.tHead) return;
    var names = Array.prototype.map.call(table.tHead.rows[0].cells, function (th) { return th.textContent.trim(); });
    Array.prototype.forEach.call(table.tBodies[0] ? table.tBodies[0].rows : [], function (row) {
        Array.prototype.forEach.call(row.cells, function (cell, i) {
            if (cell.colSpan === 1 && names[i]) cell.setAttribute('data-label', names[i]);
        });
    });
    table.classList.add('ui-stack');
});
