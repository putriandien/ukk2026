<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIPERAL</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-100">
    <?= $this->include('peminjam/layout/sidebar') ?>

    <div class="pt-3 lg:ml-64">
        <main class="p-6">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- <script>
        /* =============================
        Generic Table Search & Pagination
        ============================= */

        let tableConfig = {};

        document.addEventListener('DOMContentLoaded', () => {
            initTablePagination();
        });

        // Inisialisasi semua tabel yang punya tbody tertentu
        function initTablePagination() {
            const tables = document.querySelectorAll('tbody[id$="TableBody"]');
            tables.forEach(tbody => {
                const tableId = tbody.id.replace('Body','');
                tableConfig[tableId] = {
                    tbody: tbody,
                    allRows: Array.from(tbody.querySelectorAll('tr')),
                    filteredRows: Array.from(tbody.querySelectorAll('tr')),
                    currentPage: 1,
                    entriesPerPage: 5
                };
                updateTable(tableId);
            });
        }

        // Search umum
        function searchTable(tableId = null) {
            if(!tableId) tableId = Object.keys(tableConfig)[0];
            const searchInput = document.getElementById('searchInput');
            const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';

            const config = tableConfig[tableId];
            config.filteredRows = config.allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                return text.includes(searchTerm);
            });
            config.currentPage = 1;
            updateTable(tableId);
        }

        // Change entries per page
        function changeEntriesPerPage(tableId = null) {
            if(!tableId) tableId = Object.keys(tableConfig)[0];
            const select = document.getElementById('entriesPerPage');
            if(select) tableConfig[tableId].entriesPerPage = parseInt(select.value);
            tableConfig[tableId].currentPage = 1;
            updateTable(tableId);
        }

        // Update table display
        function updateTable(tableId) {
            const config = tableConfig[tableId];
            const start = (config.currentPage -1)*config.entriesPerPage;
            const end = start + config.entriesPerPage;

            // hide all
            config.allRows.forEach(row => row.style.display='none');

            // show current
            config.filteredRows.slice(start,end).forEach(row => row.style.display='');

            updatePagination(tableId);
        }

        // Pagination
        function updatePagination(tableId) {
            const config = tableConfig[tableId];
            const totalEntries = config.filteredRows.length;
            const totalPages = Math.ceil(totalEntries/config.entriesPerPage);
            const startIndex = (config.currentPage-1)*config.entriesPerPage;
            const endIndex = Math.min(startIndex + config.entriesPerPage, totalEntries);

            // info
            const infoEl = document.getElementById('paginationInfo');
            if(infoEl) infoEl.textContent = `Menampilkan ${totalEntries===0?0:startIndex+1} sampai ${endIndex} dari ${totalEntries} entri`;

            // controls
            const controlsEl = document.getElementById('paginationControls');
            if(!controlsEl) return;
            controlsEl.innerHTML = '';

            // prev
            const prev = document.createElement('button');
            prev.textContent = '◀';
            prev.disabled = config.currentPage===1;
            prev.onclick = ()=>{config.currentPage--; updateTable(tableId);}
            controlsEl.appendChild(prev);

            // pages
            for(let i=1;i<=totalPages;i++){
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className = i===config.currentPage?'active':'';
                btn.onclick = ()=>{config.currentPage=i; updateTable(tableId);}
                controlsEl.appendChild(btn);
            }

            // next
            const next = document.createElement('button');
            next.textContent = '▶';
            next.disabled = config.currentPage===totalPages;
            next.onclick = ()=>{config.currentPage++; updateTable(tableId);}
            controlsEl.appendChild(next);
        }
    </script> -->

</body>
</html>
