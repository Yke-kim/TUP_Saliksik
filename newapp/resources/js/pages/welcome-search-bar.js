document.addEventListener("DOMContentLoaded", () => {
        const searchInput = document.getElementById('search-bar');
        const searchIcon = document.getElementById('search-icon');

        function performSearch() {
            const query = searchInput.value.trim();
            if (query) {
                window.location.href = `/research/all?search=${encodeURIComponent(query)}`;
            }
        }

        searchInput.addEventListener('keypress', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch();
            }
        });

        searchIcon.addEventListener('click', performSearch);
    });

