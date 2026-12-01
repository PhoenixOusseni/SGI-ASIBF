import './bootstrap';
import $ from 'jquery';
import select2 from 'select2/dist/js/select2.full.js';
import 'select2/dist/css/select2.min.css';
import '../css/select2-theme.css';

window.$ = window.jQuery = $;
if (!$.fn.select2 && typeof select2 === 'function') {
    select2(window, $);
}

const activerSelects = (contexte = document) => {
    const base = document.querySelector('meta[name="referentiel"]')?.content ?? '/referentiel';

    contexte.querySelectorAll('select.field').forEach((select) => {
        if ($(select).hasClass('select2-hidden-accessible')) {
            return;
        }

        const vide = select.querySelector('option[value=""]');
        const config = {
            width: '100%',
            dropdownParent: $(document.body),
            placeholder: vide ? (vide.textContent.trim() || 'Choisir') : 'Choisir',
            allowClear: !select.required,
            language: {
                noResults: () => 'Aucun résultat',
                searching: () => 'Recherche…',
                inputTooShort: () => 'Saisissez pour rechercher',
                search: () => 'Rechercher',
            },
        };

        if (select.dataset.source) {
            config.ajax = {
                url: `${base}/${select.dataset.source}`,
                dataType: 'json',
                delay: 200,
                data: (params) => ({ q: params.term || '' }),
                processResults: (data) => ({ results: data.results }),
            };
        }

        $(select).select2(config);
        corrigerSelect2($(select).data('select2')?.dataAdapter);
    });
};

// Select2 appelle _normalizeItem sans contexte. Le module Vite est en mode strict,
// donc `this` vaut undefined et la recherche AJAX n'affiche aucun résultat.
const corrigerSelect2 = (objet) => {
    while (objet) {
        if (Object.prototype.hasOwnProperty.call(objet, '_normalizeItem') && !objet._normalizeItem.corrige) {
            const original = objet._normalizeItem;
            const corrige = function (item) {
                return original.call(this ?? { container: null }, item);
            };
            corrige.corrige = true;
            objet._normalizeItem = corrige;
        }
        objet = Object.getPrototypeOf(objet);
    }
};

const detruireSelects = (contexte) => {
    contexte.querySelectorAll('select.field').forEach((select) => {
        if ($(select).hasClass('select2-hidden-accessible')) {
            $(select).select2('destroy');
        }
    });
};

const sidebar = document.querySelector('[data-sidebar]');
const backdrop = document.querySelector('[data-sidebar-backdrop]');
const openSidebar = () => {
    sidebar?.classList.remove('-translate-x-full');
    backdrop?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
};
const closeSidebar = () => {
    sidebar?.classList.add('-translate-x-full');
    backdrop?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
};

document.querySelector('[data-sidebar-open]')?.addEventListener('click', openSidebar);
document.querySelector('[data-sidebar-close]')?.addEventListener('click', closeSidebar);
backdrop?.addEventListener('click', closeSidebar);

const filter = document.querySelector('[data-nav-filter]');
filter?.addEventListener('input', () => {
    const query = filter.value.trim().toLowerCase();

    document.querySelectorAll('[data-nav-group]').forEach((group) => {
        let visible = 0;

        group.querySelectorAll('[data-nav-item]').forEach((item) => {
            const match = query === '' || item.dataset.navItem.includes(query);
            item.classList.toggle('hidden', !match);
            if (match) {
                visible += 1;
            }
        });

        group.classList.toggle('hidden', visible === 0);
    });
});

document.querySelectorAll('[data-lignes]').forEach((table) => {
    const scope = table.closest('form') ?? table.parentElement;
    const body = table.querySelector('tbody');
    if (!body) {
        return;
    }

    const champsLigne = (row) => row.querySelectorAll('input, select, textarea');

    const reindex = () => {
        body.querySelectorAll('tr').forEach((row, index) => {
            champsLigne(row).forEach((champ) => {
                champ.name = champ.name.replace(/lignes\[\d+]/, `lignes[${index}]`);
            });
        });
    };

    scope.querySelector('[data-add-ligne]')?.addEventListener('click', () => {
        const row = body.querySelector('tr');
        if (!row) {
            return;
        }
        detruireSelects(row);
        const clone = row.cloneNode(true);
        champsLigne(clone).forEach((champ) => {
            if (champ.tagName === 'SELECT') {
                if (champ.dataset.source) {
                    [...champ.options].forEach((option) => {
                        if (option.value !== '') {
                            option.remove();
                        }
                    });
                }
                champ.value = '';
            } else {
                champ.value = '';
            }
        });
        body.appendChild(clone);
        reindex();
        activerSelects(row);
        activerSelects(clone);
    });

    table.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-ligne]');
        if (!button || body.querySelectorAll('tr').length < 2) {
            return;
        }
        button.closest('tr')?.remove();
        reindex();
    });
});

const compte = document.querySelector('[data-compte]');
const compteBouton = compte?.querySelector('[data-compte-bouton]');
const compteMenu = compte?.querySelector('[data-compte-menu]');

const fermerCompte = () => {
    compteMenu?.classList.add('hidden');
    compteBouton?.setAttribute('aria-expanded', 'false');
};

compteBouton?.addEventListener('click', (event) => {
    event.stopPropagation();
    const ouvert = compteBouton.getAttribute('aria-expanded') === 'true';
    compteMenu?.classList.toggle('hidden', ouvert);
    compteBouton.setAttribute('aria-expanded', ouvert ? 'false' : 'true');
});

document.addEventListener('click', (event) => {
    if (!compte?.contains(event.target)) {
        fermerCompte();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        fermerCompte();
    }
});

const clock = document.querySelector('[data-clock]');
if (clock) {
    const tick = () => {
        clock.textContent = new Intl.DateTimeFormat('fr-FR', {
            hour: '2-digit',
            minute: '2-digit',
        }).format(new Date());
    };

    tick();
    window.setInterval(tick, 30000);
}

activerSelects();
