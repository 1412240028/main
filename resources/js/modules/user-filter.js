/**
 * User Filter Module for SIABSEN
 * Handles live search & role filtering in User Management
 */
export function initUserFilter() {
    const searchInput = document.getElementById('user-search');
    const rows = document.querySelectorAll('.user-row');
    const filterBtns = document.querySelectorAll('.role-filter-btn');

    if (!searchInput && filterBtns.length === 0) return;

    let currentRole = 'ALL';

    function filterUsers() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        rows.forEach(row => {
            const role = row.getAttribute('data-role');
            const name = row.getAttribute('data-name') || '';
            const email = row.getAttribute('data-email') || '';

            const matchesRole = currentRole === 'ALL' || role === currentRole;
            const matchesQuery = !query || name.includes(query) || email.includes(query);

            if (matchesRole && matchesQuery) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterUsers);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => {
                b.classList.remove('bg-primary', 'text-white');
                b.classList.add('bg-slate-100', 'text-slate-600');
            });
            btn.classList.remove('bg-slate-100', 'text-slate-600');
            btn.classList.add('bg-primary', 'text-white');

            currentRole = btn.getAttribute('data-role');
            filterUsers();
        });
    });
}
