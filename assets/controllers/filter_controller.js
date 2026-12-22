import { Controller } from '@hotwired/stimulus';

/*
 * Filtre une liste par catégorie. Les boutons restent masqués sans JavaScript,
 * la liste complète est alors affichée.
 */
export default class extends Controller {
    static targets = ['controls', 'button', 'item'];

    connect() {
        this.controlsTarget.hidden = false;
    }

    select({ params: { value } }) {
        this.buttonTargets.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.filterValueParam === value));
        });
        this.itemTargets.forEach((item) => {
            item.hidden = value !== '' && item.dataset.filterValue !== value;
        });
    }
}
