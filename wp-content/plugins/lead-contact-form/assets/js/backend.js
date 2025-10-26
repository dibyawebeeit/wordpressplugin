document.addEventListener("DOMContentLoaded", function() {
    new DataTable('#example', {
        autoWidth: true,
        responsive: true,
        columnDefs: [
            { targets: "_all", defaultContent: "" } // prevent "unknown parameter" error
        ],
        language: {
            emptyTable: "No contacts found."
        }
    });
});

// Export button
document.getElementById("exportBtn").addEventListener("click", function () {
    let table = document.getElementById("example");

    // Convert table to worksheet
    let wb = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });

    // Export to Excel file
    XLSX.writeFile(wb, "lead_contacts.xlsx");
});