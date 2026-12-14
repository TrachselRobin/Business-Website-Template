import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    static values = { url: String, page: String, component: String, key: String };
    static targets = ['preview'];
    connect() { this.queue = Promise.resolve(); this.element.addEventListener('keydown', this.keydown = e => { if (e.altKey && e.key === 'Backspace') { e.preventDefault(); this.reset(); } }); }
    disconnect() { this.element.removeEventListener('keydown', this.keydown); }
    save() {
        const el = this.element;
        if (!el.checkValidity() || (el.type === 'number' && el.value === '')) { el.reportValidity(); return; }
        this.send('POST', JSON.stringify({value: el.type === 'number' ? el.valueAsNumber : el.value}));
    }
    dragover(e) { e.preventDefault(); this.element.classList.add('is-dragging'); }
    dragleave() { this.element.classList.remove('is-dragging'); }
    drop(e) { e.preventDefault(); this.dragleave(); this.file(e.dataTransfer.files[0]); }
    upload(e) { this.file(e.target.files[0]); e.target.value = ''; }
    file(file) { if (!file) return; const data = new FormData(); data.append('image',file); this.send('POST',data); }
    reset() { if (confirm('Reset to default?')) this.send('DELETE',null,true); }
    send(method,body,reset=false) {
        this.queue = this.queue.then(async () => {
            const el=this.element; el.classList.remove('has-error','is-saved'); el.classList.add('is-saving');
            try {
                const headers={'X-CSRF-Token':document.querySelector('meta[name="cms-csrf"]').content,'Accept':'application/json'};
                if (typeof body==='string') headers['Content-Type']='application/json';
                const response=await fetch(this.urlValue,{method,headers,body,credentials:'same-origin'});
                const data=await response.json(); if (!response.ok) throw new Error(data.error || 'Save failed');
                if (this.hasPreviewTarget) this.previewTarget.src=data.value;
                else if (reset) el.value=data.value;
                el.classList.add('is-saved'); el.title='Saved · Alt+Backspace: reset';
            } catch(e) { el.classList.add('has-error'); el.title=e.message; alert(e.message); }
            finally { el.classList.remove('is-saving'); }
        });
    }
}
