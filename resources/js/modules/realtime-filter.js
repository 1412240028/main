/**
 * Realtime Filter & Instant Search Module for SIABSEN
 * Provides zero-latency client-side search, live table filtering, and dynamic count badges
 */
export function initRealtimeFilter() {
    const searchInputs = document.querySelectorAll('[data-realtime-search]');

    searchInputs.forEach(input => {
        const tableId = input.getAttribute('data-realtime-search');
        const table = document.getElementById(tableId);
        if (!table) return;

        const countBadge = document.querySelector(`[data-realtime-count="${tableId}"]`);

        function performFilter() {
            const query = input.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr:not(.empty-search-row):not(.empty-data-row)');
            let visibleCount = 0;

            const activeSelects = Array.from(document.querySelectorAll(`[data-realtime-table="${tableId}"]`));
            const activeBtn = document.querySelector(`[data-realtime-btn-table="${tableId}"].active-filter`);
            const btnRoleFilter = activeBtn ? activeBtn.getAttribute('data-role') : 'ALL';

            rows.forEach(row => {
                const text = (row.getAttribute('data-search-text') || row.textContent).toLowerCase();
                const matchesQuery = !query || text.includes(query);

                let matchesSelects = true;
                activeSelects.forEach(select => {
                    const filterKey = select.getAttribute('data-realtime-filter');
                    const selectedVal = select.value;
                    if (selectedVal !== '' && selectedVal !== 'ALL') {
                        const rowVal = row.getAttribute(`data-${filterKey}`);
                        if (rowVal !== null && rowVal !== selectedVal) {
                            matchesSelects = false;
                        }
                    }
                });

                const rowRole = row.getAttribute('data-role');
                const matchesRole = !btnRoleFilter || btnRoleFilter === 'ALL' || rowRole === btnRoleFilter;

                if (matchesQuery && matchesSelects && matchesRole) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countBadge) {
                if (query || activeSelects.some(s => s.value !== '' && s.value !== 'ALL') || (btnRoleFilter && btnRoleFilter !== 'ALL')) {
                    countBadge.textContent = `${visibleCount} data ditemukan`;
                    countBadge.classList.remove('hidden');
                } else {
                    countBadge.classList.add('hidden');
                }
            }

            let emptyRow = table.querySelector('.empty-search-row');
            if (visibleCount === 0 && rows.length > 0) {
                if (!emptyRow) {
                    const colSpan = table.querySelectorAll('thead th').length || 6;
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'empty-search-row';
                    emptyRow.innerHTML = `
                        <td colspan="${colSpan}" class="py-8 px-5 text-center text-slate-400">
                            <span class="material-symbols-outlined text-[36px] mb-2 text-slate-300">search_off</span>
                            <p class="font-body-sm text-sm text-slate-500">Tidak ada data yang cocok dengan pencarian "${query || 'filter saat ini'}".</p>
                        </td>
                    `;
                    table.querySelector('tbody').appendChild(emptyRow);
                } else {
                    emptyRow.style.display = '';
                    const textP = emptyRow.querySelector('p');
                    if (textP) textP.textContent = `Tidak ada data yang cocok dengan pencarian "${query || 'filter saat ini'}".`;
                }
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        }

        input.addEventListener('input', performFilter);

        const matchingSelects = document.querySelectorAll(`[data-realtime-table="${tableId}"]`);
        matchingSelects.forEach(select => {
            select.addEventListener('change', performFilter);
        });

        const matchingBtns = document.querySelectorAll(`[data-realtime-btn-table="${tableId}"]`);
        matchingBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                matchingBtns.forEach(b => {
                    b.classList.remove('active-filter', 'bg-primary', 'text-white');
                    b.classList.add('bg-slate-100', 'text-slate-600');
                });
                btn.classList.add('active-filter', 'bg-primary', 'text-white');
                btn.classList.remove('bg-slate-100', 'text-slate-600');
                performFilter();
            });
        });

        // Perform initial filter on load if there's prefilled value
        if (input.value) performFilter();
    });
}
