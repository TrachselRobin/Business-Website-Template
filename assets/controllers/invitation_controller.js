import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['submit', 'url', 'result', 'error'];

    connect() {
        this.clear();
    }

    disconnect() {
        this.clear();
    }

    clear() {
        this.request?.abort();
        this.urlTarget.value = '';
        this.resultTarget.hidden = true;
        this.errorTarget.hidden = true;
        this.submitTarget.disabled = false;
    }

    async create(event) {
        event.preventDefault();
        const form = event.currentTarget;
        this.clear();
        this.submitTarget.disabled = true;
        this.request = new AbortController();
        const { signal } = this.request;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json' },
                cache: 'no-store',
                signal,
            });

            if (response.status !== 201) {
                throw new Error();
            }

            const { url, rows } = await response.json();
            if (!signal.aborted) {
                this.urlTarget.value = url;
                this.resultTarget.hidden = false;
                this.urlTarget.select();
                form.reset();
                document.getElementById('invitation-rows').innerHTML = rows;
            }
        } catch {
            if (!signal.aborted) {
                this.errorTarget.hidden = false;
            }
        } finally {
            if (!signal.aborted) {
                this.submitTarget.disabled = false;
            }
        }
    }

    async copy() {
        this.urlTarget.select();
        try {
            await navigator.clipboard.writeText(this.urlTarget.value);
        } catch {
            // Keep the URL selected for manual copying on non-HTTPS development hosts.
            this.urlTarget.focus();
        }
    }
}
