(() => {
            const container = document.querySelector('[data-blog-description]');

            if (!container) return;

            async function loadDescription() {
                container.setAttribute('aria-busy', 'true');
                container.replaceChildren();

                const status = document.createElement('p');
                status.setAttribute('role', 'status');
                status.textContent = 'Loading...';
                container.appendChild(status);

                try {
                    const descriptionUrl = window.location.pathname.replace(
                        /^\/blog\//,
                        '/blog-content/'
                    );
                    
                    const response = await fetch(descriptionUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'text/html',
                            'X-CSRF-TOKEN': container.dataset.csrfToken,
                        },
                        signal: AbortSignal.timeout(15000),
                    });

                    if (!response.ok) {
                        throw new Error(`Description request failed (HTTP ${response.status})`);
                    }

                    const html = await response.text();

                    // Render the saved rich text, as the existing Blade does.
                    container.innerHTML = html;
                } catch (error) {
                    console.warn('Loading...', error);
                } finally {
                    container.setAttribute('aria-busy', 'false');
                }
            }

            loadDescription();
        })();