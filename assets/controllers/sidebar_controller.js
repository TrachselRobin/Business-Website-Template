import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    connect() {
        const collapsed = localStorage.getItem('dashboard.sidebar.collapsed') === 'true';

        this.element.classList.toggle('collapsed', collapsed);
    }

    toggle() {
        const collapsed = this.element.classList.toggle('collapsed');

        localStorage.setItem('dashboard.sidebar.collapsed', String(collapsed));
    }
}
