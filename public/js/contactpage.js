



 
  function openImportModal() {
    const modal = new bootstrap.Modal(document.getElementById('importModal'));
    modal.show();
  }





   function openColumnsModal() {
    var myModal = new bootstrap.Modal(document.getElementById('importcolModal'));
    myModal.show();
  }

  function exportExcel() {
    window.location.href = "/contacts/export/excel";
  }
  
  function exportPdf() {
    window.location.href = "/contacts/export/pdf";
  }
  
  function exportAllExcel() {
    window.location.href = "/contacts/export/all-excel";
  }
  
  document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
  
    const fileInput = document.getElementById('importFile');
    const formData = new FormData();
    formData.append('file', fileInput.files[0]);
  
    fetch('/import-contacts', {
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

function exportTableToXLSX(tableId, filename = 'contacts.xlsx') {
    const table = document.getElementById(tableId);
    const workbook = XLSX.utils.table_to_book(table, {sheet: "Sheet1"});
    XLSX.writeFile(workbook, filename);
}

function exportPdf() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // Extract the table
  const table = document.querySelector("#contact-table");

  // Convert table to autoTable format
  doc.autoTable({
    html: '#contact-table',
    theme: 'grid',
    headStyles: { fillColor: [0, 123, 255] },
    styles: {
      fontSize: 8,
      cellPadding: 2
    }
  });

  doc.save("contacts.pdf");
}

  function exportAllExcel() {
  const table = document.getElementById('contact-table');
  const wb = XLSX.utils.table_to_book(table, { sheet: "All Contacts" });
  XLSX.writeFile(wb, "contacts_all.xlsx");
}

  document.getElementById('rowLimitSelect').addEventListener('change', function () {
    const selectedLimit = this.value;
    
    // Assuming you're using Bootstrap Table plugin
    $('#contact-table').bootstrapTable('refreshOptions', {
      pageSize: parseInt(selectedLimit)
    });
  });

document.getElementById('verificationFilter').addEventListener('change', function () {
  const selectedStatus = this.value;
  const rows = document.querySelectorAll('#contact-table tbody tr');

  rows.forEach(row => {
    const statusCell = row.querySelector('td[data-verification]');
    const status = statusCell ? statusCell.getAttribute('data-verification') : '';

    if (selectedStatus === 'All' || status === selectedStatus) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});

  document.getElementById('tableSearchInput').addEventListener('input', function () {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#contact-table tbody tr');

    rows.forEach(row => {
      const rowText = row.textContent.toLowerCase();
      if (rowText.includes(searchValue)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
  function openColumnsModal() {
    const modal = new bootstrap.Modal(document.getElementById('importcolModal'));
    modal.show();
  }

document.addEventListener("DOMContentLoaded", function () {
  const segmentFilter = document.querySelector('.form-select.form-select-sm'); // Adjust selector if needed

  segmentFilter.addEventListener("change", function () {
    const selected = this.value.toLowerCase();
    const rows = document.querySelectorAll("#contact-table tbody tr");

    rows.forEach(row => {
      const segmentCell = row.querySelector(".col-segment");
      const cellValue = segmentCell ? segmentCell.textContent.toLowerCase().trim() : "";

      if (selected === "all" || selected === "") {
        row.style.display = ""; // Show all
      } else {
        row.style.display = cellValue.includes(selected) ? "" : "none";
      }
    });
  });
});

  const initiallyHidden = ["col-firstname","col-lastname","col-companyname","col-email","col-telephone","col-gsttype","col-panno","col-customertype","col-line1","col-line2","col-pincode","col-dob","col-city","col-state","col-country","col-membershiptype","col-segment"];

  function toggleColumnVisibility(className, show) {
    const elements = document.querySelectorAll(`th.${className}, td.${className}`);
    elements.forEach(el => {
      el.style.display = show ? "" : "none";
    });
  }

  function updateButtonState(className, show) {
    const button = document.querySelector(`.column-toggle[data-column="${className}"]`);
    if (button) {
      button.classList.toggle("btn-primary", show);
      button.classList.toggle("btn-light", !show);
    }
  }

  function applyInitialColumnState() {
    initiallyHidden.forEach(className => {
      toggleColumnVisibility(className, false);
      updateButtonState(className, false);
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    // Column toggle buttons
    document.querySelectorAll(".column-toggle").forEach(button => {
      button.addEventListener("click", function () {
        const className = this.getAttribute("data-column");
        const isVisible = this.classList.contains("btn-primary");
        toggleColumnVisibility(className, !isVisible);
        updateButtonState(className, !isVisible);
      });
    });

    // Attach Bootstrap Table event after render
    const table = document.getElementById('contact-table');
    if (table) {
      $(table).on('post-body.bs.table', function () {
        applyInitialColumnState(); // Now run AFTER Bootstrap Table finishes rendering
      });
    }
  });

  // Clear the location input and reset filter
  function clearLocationInput() {
    const input = document.getElementById('locationInput');
    input.value = '';
    filterByLocation(); // reset filter
  }

  // Filter rows based on city (location)
  function filterByLocation() {
    const inputVal = document.getElementById('locationInput').value.trim().toLowerCase();
    const rows = document.querySelectorAll('#contact-table tbody tr');

    rows.forEach(row => {
      const cityCell = row.querySelector('.col-city');
      const cityText = cityCell ? cityCell.textContent.trim().toLowerCase() : '';

      if (!inputVal || inputVal === 'all') {
        row.style.display = ''; // show all
      } else {
        row.style.display = cityText.includes(inputVal) ? '' : 'none';
      }
    });
  }

  // Add event listener on input
  document.addEventListener('DOMContentLoaded', function () {
    const locationInput = document.getElementById('locationInput');
    if (locationInput) {
      locationInput.addEventListener('input', filterByLocation);
    }
  });


  // Clear the input field and reset table filter
  function clearMembershipInput() {
    const input = document.getElementById('membershipInput');
    input.value = '';
    filterByMembership(); // reset filtering
  }

  // Filter rows based on membership type
  function filterByMembership() {
    const inputVal = document.getElementById('membershipInput').value.trim().toLowerCase();
    const rows = document.querySelectorAll('#contact-table tbody tr');

    rows.forEach(row => {
      const membershipCell = row.querySelector('.col-membershiptype');
      const membershipText = membershipCell ? membershipCell.textContent.trim().toLowerCase() : '';

      if (!inputVal || inputVal === 'all') {
        row.style.display = ''; // show all
      } else {
        row.style.display = membershipText.includes(inputVal) ? '' : 'none';
      }
    });
  }

  // Add event listener on input
  document.addEventListener('DOMContentLoaded', function () {
    const membershipInput = document.getElementById('membershipInput');
    if (membershipInput) {
      membershipInput.addEventListener('input', filterByMembership);
    }
  });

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

