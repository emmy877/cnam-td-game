/**
 * Formulaire de création du personnage (FOURNI).
 *
 * Met à jour le compteur de points restants et désactive le bouton
 * tant que la somme des 4 caractéristiques n'est pas égale au total attendu.
 *
 * ⚠️ Ce script n'est qu'une aide : la validation doit AUSSI être faite en PHP.
 */
document.addEventListener('DOMContentLoaded', () => {
    const formulaire = document.getElementById('form-personnage');
    if (!formulaire) {
        return;
    }

    const total = parseInt(formulaire.dataset.total, 10) || 10;
    const champs = formulaire.querySelectorAll('input.stat');
    const affichage = document.getElementById('points-restants');
    const compteur = affichage.closest('.compteur');
    const bouton = document.getElementById('btn-valider-personnage');

    function mettreAJour() {
        let somme = 0;
        champs.forEach((champ) => {
            somme += parseInt(champ.value, 10) || 0;
        });

        const restants = total - somme;
        affichage.textContent = restants;

        compteur.classList.toggle('ok', restants === 0);
        compteur.classList.toggle('erreur', restants !== 0);
        bouton.disabled = restants !== 0;
    }

    champs.forEach((champ) => champ.addEventListener('input', mettreAJour));
    mettreAJour();
});
