document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('novoOpravilo');
    const gumb = document.getElementById('dodajNalogo');
    const seznam = document.getElementById('seznamOpravil');
    const stevecOdprtih = document.getElementById('stevecOdprtih');
    const stevecDokoncanih = document.getElementById('stevecDokoncanih');

    if (!input || !gumb || !seznam || !stevecOdprtih || !stevecDokoncanih) {
        return;
    }

    function posodobiStevce() {
        const opravila = seznam.querySelectorAll('li');
        const dokoncana = seznam.querySelectorAll('input[type="checkbox"]:checked');
        stevecDokoncanih.textContent = dokoncana.length;
        stevecOdprtih.textContent = opravila.length - dokoncana.length;
    }

    function dodajOpravilo() {
        const besedilo = input.value.trim();

        if (besedilo === '') {
            return;
        }

        const element = document.createElement('li');
        element.className = 'list-group-item d-flex align-items-center gap-2';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'form-check-input mt-0';

        const tekst = document.createElement('span');
        tekst.className = 'todo-text flex-grow-1';
        tekst.textContent = besedilo;

        const izbrisi = document.createElement('button');
        izbrisi.type = 'button';
        izbrisi.className = 'btn btn-sm btn-outline-danger';
        izbrisi.textContent = 'Izbriši';

        checkbox.addEventListener('change', function () {
            if (checkbox.checked) {
                tekst.classList.add('done');
            } else {
                alert('Naloga bo ponovno aktivna.');
                tekst.classList.remove('done');
            }
            posodobiStevce();
        });

        izbrisi.addEventListener('click', function () {
            element.remove();
            posodobiStevce();
        });

        element.appendChild(checkbox);
        element.appendChild(tekst);
        element.appendChild(izbrisi);
        seznam.appendChild(element);
        input.value = '';
        input.focus();
        posodobiStevce();
    }

    gumb.addEventListener('click', dodajOpravilo);
    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            dodajOpravilo();
        }
    });

    posodobiStevce();
});
