document.getElementById('tableSearchInput').addEventListener('input', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#employee-table tbody tr');

    rows.forEach(row => {
      const rowText = row.textContent.toLowerCase();
      if (rowText.includes(searchValue)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });

  document.getElementById('rowLimitSelect').addEventListener('change', function () {
    const selectedLimit = this.value;
    
    // Assuming you're using Bootstrap Table plugin
    $('#employee-table').bootstrapTable('refreshOptions', {
      pageSize: parseInt(selectedLimit)
    });
  });

   
  document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
  
    const fileInput = document.getElementById('importFile');
    const formData = new FormData();
    formData.append('file', fileInput.files[0]);
  
    fetch('/import-employee', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('File imported successfully!');
        location.reload(); // or reload table via AJAX
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Upload failed:', error);
      alert('Upload failed.');
    });
  });

function exportTableToXLSX(tableId, filename = 'employees.xlsx') {
    const table = document.getElementById(tableId);
    const workbook = XLSX.utils.table_to_book(table, {sheet: "Sheet1"});
    XLSX.writeFile(workbook, filename);
}

function exportPdf() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // Extract the table
  const table = document.querySelector("#employee-table");

  // Convert table to autoTable format
  doc.autoTable({
    html: '#employee-table',
    theme: 'grid',
    headStyles: { fillColor: [0, 123, 255] },
    styles: {
      fontSize: 8,
      cellPadding: 2
    }
  });

  doc.save("employees.pdf");
}

  function exportAllExcel() {
  const table = document.getElementById('employee-table');
  const wb = XLSX.utils.table_to_book(table, { sheet: "All Contacts" });
  XLSX.writeFile(wb, "employees_all.xlsx");
}


function openColumnsModal() {
    var myModal = new bootstrap.Modal(document.getElementById('importcolModal'));
    myModal.show();
  }