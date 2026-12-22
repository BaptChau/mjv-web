import { Controller } from '@hotwired/stimulus';

/*
 * Bascule clair / sombre. Le thème enregistré est appliqué avant le premier
 * rendu par le script en ligne de base.html.twig.
 */
export default class extends Controller {
    static targets = ['light', 'dark', 'label'];

    connect() {
        this.render();
    }

    toggle() {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        localStorage.setItem('theme', next);
        window.dispatchEvent(new CustomEvent('theme:changed'));
    }

    render() {
        const dark = document.documentElement.dataset.theme === 'dark';
        this.lightTargets.forEach((el) => { el.hidden = dark; });
        this.darkTargets.forEach((el) => { el.hidden = !dark; });
        this.labelTargets.forEach((el) => { el.textContent = dark ? 'Passer en clair' : 'Passer en sombre'; });
    }
}
