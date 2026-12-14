import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['trigger', 'menu', 'search', 'item'];

    connect() {
        this.close();
    }

    toggle() {
        this.menuTarget.hidden ? this.open() : this.close();
    }

    open() {
        this.menuTarget.hidden = false;
        this.triggerTarget.setAttribute('aria-expanded', 'true');

        if (this.hasSearchTarget) {
            this.searchTarget.focus();
        }
    }

    close() {
        this.menuTarget.hidden = true;
        this.triggerTarget.setAttribute('aria-expanded', 'false');

        if (this.hasSearchTarget) {
            this.searchTarget.value = '';
            this.filter();
        }
    }

    outside(event) {
        if (!this.element.contains(event.target)) {
            this.close();
        }
    }

    escape() {
        if (!this.menuTarget.hidden) {
            this.close();
            this.triggerTarget.focus();
        }
    }

    filter() {
        if (!this.hasSearchTarget) {
            return;
        }

        const query = this.searchTarget.value.toLowerCase().trim();

        this.itemTargets.forEach(item => {
            item.hidden = !item.textContent.toLowerCase().includes(query);
        });
    }
}
