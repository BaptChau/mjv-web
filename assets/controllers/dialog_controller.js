import { Controller } from '@hotwired/stimulus';

/*
 * Ouvre le <dialog> dont l'id est donné par data-dialog-id-value.
 * La fermeture est native (Échap, <form method="dialog">).
 */
export default class extends Controller {
    static values = { id: String };

    open() {
        document.getElementById(this.idValue)?.showModal();
    }
}
