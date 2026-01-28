document.addEventListener('DOMContentLoaded', () => {
    const paginationLinks = document.querySelectorAll('.pagination a');

    if (paginationLinks.length > 0) {
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const url = this.href;

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // Parse the returned HTML and update the research list
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const newList = doc.querySelector('div > div'); // The research list container
                    const newPagination = doc.querySelector('.pagination');

                    // Update research list
                    const researchContainer = document.querySelector('div > div'); 
                    researchContainer.innerHTML = newList.innerHTML;

                    // Update pagination
                    const paginationContainer = document.querySelector('.pagination');
                    paginationContainer.innerHTML = newPagination.innerHTML;

                    // Re-attach event listeners for new pagination links
                    const newLinks = paginationContainer.querySelectorAll('a');
                    newLinks.forEach(l => l.addEventListener('click', arguments.callee));
                })
                .catch(err => console.error('Pagination error:', err));
            });
        });
    }
});
