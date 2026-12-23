(function () {
    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        const link = event.target.closest('.pagination-wrap a');
        if (
            !link ||
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            (link.target && link.target !== '_self') ||
            link.hasAttribute('download')
        ) {
            return;
        }

        const container = link.closest('[data-ajax-pagination]');
        if (!container) {
            return;
        }

        if (!container.id) {
            console.error('Pagination AJAX requires an id on [data-ajax-pagination].');
            return;
        }

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) {
            return;
        }

        event.preventDefault();

        if (container.getAttribute('aria-busy') === 'true') {
            return;
        }

        container.setAttribute('aria-busy', 'true');

        fetch(url.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Pagination request failed (' + response.status + ').');
                }

                return response.text();
            })
            .then(function (html) {
                const documentFromResponse = new DOMParser().parseFromString(html, 'text/html');
                const updatedContainer = documentFromResponse.getElementById(container.id);

                if (!updatedContainer) {
                    throw new Error('The paginated content was not found in the response.');
                }

                container.innerHTML = updatedContainer.innerHTML;
            })
            .catch(function (error) {
                console.error('Unable to load the requested pagination page:', error);

                let errorMessage = container.querySelector('[data-pagination-error]');
                if (!errorMessage) {
                    errorMessage = document.createElement('p');
                    errorMessage.dataset.paginationError = '';
                    errorMessage.className = 'text-danger px-3 py-2 mb-0';
                    errorMessage.setAttribute('role', 'alert');
                    container.prepend(errorMessage);
                }

                errorMessage.textContent = 'Halaman gagal dimuat. Silakan coba lagi.';
            })
            .finally(function () {
                container.removeAttribute('aria-busy');
            });
    });
})();
