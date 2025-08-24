// Print Customer List

async function customerdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Customer List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("customerTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("customer_list_report.pdf");
}

// Print Contact List

async function printContacts() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Contact List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("contactTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("contact_list_report.pdf");
}

// Print Lead List

async function leaddownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Lead List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("leadTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("lead_list_report.pdf");
}

// Print Opportunities List

async function opportunitiesdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Opportunities List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("opportunitiesTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("opportunities_list_report.pdf");
}

// Print Sales List

async function salesdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Sales List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("salesTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("sales_list_report.pdf");
}

// Print Marketing List

async function marketingdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Marketing List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("marketingTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("marketing_list_report.pdf");
}

// Print Support List

async function supportdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Support List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("supportTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("support_list_report.pdf");
}

// Print Analytics List

async function analyticsdownloadPDF() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF("p", "mm", "a4");
    const title = "Analytics List Report";
    pdf.setFontSize(18);
    pdf.text(title, pdf.internal.pageSize.getWidth() / 2, 20, { align: "center" });
    const table = document.getElementById("analyticsTable");
    if (!table) {
        alert("Table not found!");
        return;
    }

    const cloneTable = table.cloneNode(true);
    const actionsIndex = Array.from(table.rows[0].cells).findIndex(
        cell => cell.textContent.trim() === "Actions"
    );
    Array.from(cloneTable.rows).forEach(row => {
        if (actionsIndex !== -1) {
            row.deleteCell(actionsIndex);
        }
    });

    pdf.autoTable({
        html: cloneTable,
        startY: 30,
        styles: {
            fontSize: 10,
            cellPadding: 2,
        },
        headStyles: {
            fillColor: [63, 127, 191],
        },
        theme: "striped",
    });
    pdf.save("Analytics_list_report.pdf");
}