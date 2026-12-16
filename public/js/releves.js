const section = document.getElementById('releves');
const idBac = section.dataset.bac;
const liste = document.getElementById('liste-releves');
const zoneMessage = document.getElementById('message-releve');

function formaterDate(dateSql) {
    const date = new Date(dateSql.replace(' ', 'T'));
    return date.toLocaleString('fr-FR', { dateStyle: 'short', timeStyle: 'short' });
}

async function chargerReleves() {
    try {
        const reponse = await fetch(`/releves?bac=${idBac}`);

        if (!reponse.ok) {
            throw new Error(`Erreur ${reponse.status}`);
        }

        const releves = await reponse.json();
        liste.replaceChildren();

        for (const releve of releves) {
            const ligne = document.createElement('tr');
            const valeurs = [
                formaterDate(releve.date_releve),
                `${releve.temperature} °C`,
                releve.ph,
                `${releve.nitrites} mg/L`,
                `${releve.nitrates} mg/L`,
            ];

            for (const valeur of valeurs) {
                const cellule = document.createElement('td');
                cellule.textContent = valeur;
                ligne.appendChild(cellule);
            }

            liste.appendChild(ligne);
        }
    } catch (erreur) {
        zoneMessage.className = 'alert alert-danger';
        zoneMessage.textContent = 'Impossible de charger les relevés. Réessayez plus tard.';

        
    }
    
}

chargerReleves();

const formulaire = document.getElementById('formulaire-releve');

function nombreValide(valeur, min, max) {
    if (valeur === '') {
        return false;
    }
    const nombre = Number(valeur);
    return !Number.isNaN(nombre) && nombre >= min && (max === null || nombre <= max);
}

function verifier(donnees) {
    const erreurs = {};

    if (donnees.date_releve === '') {
        erreurs.date_releve = 'La date est obligatoire';
    } else if (new Date(donnees.date_releve) > new Date()) {
        erreurs.date_releve = 'La date ne peut pas être dans le futur';
    }
    if (!nombreValide(donnees.temperature, 0, 40)) {
        erreurs.temperature = 'La température doit être entre 0 et 40 °C';
    }
    if (!nombreValide(donnees.ph, 0, 14)) {
        erreurs.ph = 'Le pH doit être entre 0 et 14';
    }
    if (!nombreValide(donnees.nitrites, 0, null)) {
        erreurs.nitrites = 'Les nitrites doivent être 0 ou plus';
    }
    if (!nombreValide(donnees.nitrates, 0, null)) {
        erreurs.nitrates = 'Les nitrates doivent être 0 ou plus';
    }

    return erreurs;
}

function afficherErreurs(erreurs) {
    for (const champ of formulaire.querySelectorAll('input')) {
        const zoneErreur = champ.nextElementSibling;

        if (erreurs[champ.name]) {
            champ.classList.add('is-invalid');
            zoneErreur.textContent = erreurs[champ.name];
        } else {
            champ.classList.remove('is-invalid');
            zoneErreur.textContent = '';
        }
    }
}

formulaire.addEventListener('submit', async (evenement) => {
    evenement.preventDefault();
    zoneMessage.className = '';
    zoneMessage.textContent = '';

    const donnees = Object.fromEntries(new FormData(formulaire));
    const erreurs = verifier(donnees);
    afficherErreurs(erreurs);

    if (Object.keys(erreurs).length > 0) {
        return;
    }

    donnees.id_bac = Number(idBac);

    try {
        const reponse = await fetch('/releves', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(donnees),
        });
        const resultat = await reponse.json();

        if (reponse.status === 201) {
            zoneMessage.className = 'alert alert-success';
            zoneMessage.textContent = resultat.message;
            formulaire.reset();
            chargerReleves();
        } else if (reponse.status === 422) {
            afficherErreurs(resultat.erreurs);
        } else {
            throw new Error(`Erreur ${reponse.status}`);
        }
    } catch (erreur) {
        console.error(erreur);
        zoneMessage.className = 'alert alert-danger';
        zoneMessage.textContent = "L'enregistrement a échoué. Réessayez plus tard.";
    }
});
