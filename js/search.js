// Get all search inputs
const searchInputs = document.querySelectorAll("[data-search-for]");

// Apply search functionality to each table
searchInputs.forEach(function(searchInput){

    const tableId = searchInput.dataset.searchFor;
    const tableBody = document.getElementById(tableId);

    if(!tableBody) return;

    searchInput.addEventListener("input", function() {
        const searchValue = searchInput.value.toLowerCase().trim();

        const rows = tableBody.querySelectorAll("tr");
        rows.forEach(function(row) {
            const rowText = row.textContent.toLowerCase();
            if(rowText.includes(searchValue)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
});