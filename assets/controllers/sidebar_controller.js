import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    connect() {
        const preference = localStorage.getItem('dashboard.sidebar.collapsed');
        const collapsed = preference === null ? window.matchMedia('(max-width: 720px)').matches : preference === 'true';

        this.element.classList.toggle('collapsed', collapsed);
    }

    toggle() {
        const collapsed = this.element.classList.toggle('collapsed');

        localStorage.setItem('dashboard.sidebar.collapsed', String(collapsed));
    }
}
