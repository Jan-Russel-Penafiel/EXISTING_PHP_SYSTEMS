function exportToPDF() {
    // Get the report content
    const content = document.querySelector('.report-content');
    
    // Configure PDF options
    const opt = {
        margin: 1,
        filename: 'report.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    
    // Generate PDF
    html2pdf().set(opt).from(content).save();
}

function exportToExcel() {
    // Get the table element
    const table = document.querySelector('.report-table');
    
    // Convert table to worksheet
    const ws = XLSX.utils.table_to_sheet(table);
    
    // Create workbook and add worksheet
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Report');
    
    // Save file
    XLSX.writeFile(wb, 'report.xlsx');
} 