/**
 * Écran de combat (FOURNI).
 *
 * Toutes les 5 secondes, ce script appelle :
 *
 *     index.php?page=etat_combat&id=<id du combat>
 *
 * (CombatController::etat) et met à jour la page avec la réponse. Le PHP doit renvoyer
 * (avec l'en-tête Content-Type: application/json) un objet de la forme :
 *
 * {
 *   "id": 12,
 *   "statut": "en_cours",              // ou "termine"
 *   "numero_tour": 5,
 *   "mon_tour": true,                  // est-ce au joueur connecté de jouer ?
 *   "soin_disponible": false,
 *   "competence_disponible": true,     // (étape 8)
 *   "joueur": {
 *     "id": 1, "nom": "Aragorn", "pv": 21, "pv_max": 35,
 *     "recharge_soin": 2,              // (étape 8) tours avant le prochain soin, 0 = disponible
 *     "recharge_competence": 0,        // (étape 8) idem pour la compétence
 *     "competence": "Bouclier",        // (étape 8) nom de la compétence
 *     "etats": ["🛡️ En garde", "🔥 Combo +2"]   // (étape 8) badges affichés sous l'avatar
 *   },
 *   "adversaire": { ... mêmes clés que "joueur" ... },
 *   "vainqueur": null,                 // ou le nom du vainqueur
 *   "journal": [                       // de la plus récente à la plus ancienne
 *     {
 *       "numero_tour": 4,
 *       "personnage_id": 2,            // id du personnage qui a joué
 *       "type": "attaque",             // "attaque", "soin", "abandon" (+ étape 8 : "parade", "rage"…)
 *       "valeur": 9,                   // dégâts infligés ou PV récupérés
 *       "esquive": false,
 *       "critique": false,             // (étape 8)
 *       "description": "Legolas attaque et inflige 9 dégâts."
 *     }
 *   ]
 * }
 *
 * À chaque nouvelle ligne du journal (la sienne ou celle de l'adversaire), les avatars sont animés,
 * l'une après l'autre : attaque, coup reçu, esquive, soin, parade, compétences, poison,
 * événements d'arène, abandon, puis victoire / défaite à la fin du combat.
 *
 * En cas d'erreur (combat introuvable, utilisateur non connecté…), le PHP
 * renvoie un code HTTP d'erreur (403, 404…) et { "erreur": "message" }.
 */
document.addEventListener('DOMContentLoaded', () => {
    const conteneur = document.getElementById('combat');
    if (!conteneur) {
        return;
    }

    const combatId = conteneur.dataset.combatId;
    const INTERVALLE_MS = 5000;
    let minuterie = null;

    const el = (id) => document.getElementById(id);

    // Confirmation avant abandon
    const boutonAbandon = el('btn-abandon');
    if (boutonAbandon) {
        boutonAbandon.addEventListener('click', (evenement) => {
            if (!window.confirm('Voulez-vous vraiment abandonner ce combat ?')) {
                evenement.preventDefault();
            }
        });
    }

    function majCombattant(prefixe, combattant) {
        el('nom-' + prefixe).textContent = combattant.nom;
        el('pv-' + prefixe).textContent = combattant.pv;
        el('pv-max-' + prefixe).textContent = combattant.pv_max;

        const pourcentage = combattant.pv_max > 0
            ? Math.max(0, Math.min(100, Math.round((combattant.pv / combattant.pv_max) * 100)))
            : 0;
        const barre = el('barre-pv-' + prefixe);
        barre.style.width = pourcentage + '%';
        barre.classList.toggle('bas', pourcentage <= 50 && pourcentage > 25);
        barre.classList.toggle('critique', pourcentage <= 25);

        // Badges d'état (étape 8) : « En garde », « Empoisonné »…
        const etats = el('etats-' + prefixe);
        if (etats) {
            etats.innerHTML = '';
            (combattant.etats || []).forEach((texte) => {
                const badge = document.createElement('li');
                badge.textContent = texte;
                etats.appendChild(badge);
            });
        }
    }

    // Affiche « (2) » après le nom du bouton tant que l'action se recharge
    function majRecharge(id, recharge) {
        const element = el(id);
        if (element) {
            element.textContent = recharge > 0 ? ' (' + recharge + ')' : '';
        }
    }

    function majJournal(journal) {
        const liste = el('journal');
        liste.innerHTML = '';

        journal.forEach((action) => {
            const ligne = document.createElement('li');
            const tour = document.createElement('span');
            tour.className = 'journal-tour';
            tour.textContent = 'Tour ' + action.numero_tour;
            ligne.appendChild(tour);
            ligne.appendChild(document.createTextNode(' ' + action.description));
            liste.appendChild(ligne);
        });
    }

    // ---------------------------------------------------------------
    //  Animations des avatars
    // ---------------------------------------------------------------

    // Nombre de lignes du journal déjà animées, mémorisé pendant la session du navigateur
    // (pour ne pas rejouer les mêmes animations à chaque rafraîchissement).
    const CLE_MEMOIRE = 'combat-' + combatId + '-actions-vues';
    const DELAI_ENTRE_ANIMATIONS_MS = 1100;

    function lireMemoire() {
        try {
            const valeur = sessionStorage.getItem(CLE_MEMOIRE);
            return valeur === null ? null : parseInt(valeur, 10);
        } catch (e) {
            return null;
        }
    }

    function ecrireMemoire(nombre) {
        try {
            sessionStorage.setItem(CLE_MEMOIRE, String(nombre));
        } catch (e) {
            // stockage indisponible (navigation privée…) : tant pis, pas d'animation mémorisée
        }
    }

    // Rejoue une animation CSS même si la classe était déjà présente
    function jouer(element, classe) {
        if (!element) {
            return;
        }
        element.classList.remove(classe);
        void element.offsetWidth; // force le navigateur à « oublier » l'animation précédente
        element.classList.add(classe);
        element.addEventListener('animationend', () => element.classList.remove(classe), { once: true });
    }

    // Affiche un texte qui s'envole au-dessus d'un avatar
    function bulle(element, texte, type) {
        if (!element) {
            return;
        }
        const span = document.createElement('span');
        span.className = 'bulle bulle-' + type;
        span.textContent = texte;
        element.parentElement.appendChild(span);
        span.addEventListener('animationend', () => span.remove(), { once: true });
    }

    // Affiche le bandeau d'un événement d'arène
    function banniere(texte) {
        const element = el('banniere-evenement');
        if (!element) {
            return;
        }
        element.textContent = texte;
        element.hidden = false;
        jouer(element, 'anim-banniere');
        setTimeout(() => { element.hidden = true; }, 3000);
    }

    // Les coups portés : type → texte affiché au-dessus de l'attaquant (null = rien)
    const COUPS = {
        attaque: null,
        attaque_puissante: 'Attaque puissante !',
        attaque_rapide: 'Attaque rapide !',
        rage: 'Rage !',
        boule_de_feu: 'Boule de feu !',
        tir_precis: 'Tir précis !',
        riposte: 'Riposte !',
    };
    const COUPS_FORTS = ['attaque_puissante', 'rage', 'boule_de_feu'];

    function animerCoup(action, acteur, cible) {
        if (COUPS[action.type]) {
            bulle(acteur, COUPS[action.type], 'info');
        }
        jouer(acteur, COUPS_FORTS.includes(action.type) ? 'anim-attaque-forte' : 'anim-attaque');

        // La cible réagit au moment où l'attaquant arrive sur elle
        setTimeout(() => {
            if (action.esquive) {
                jouer(cible, 'anim-esquive');
                bulle(cible, 'Esquive !', 'esquive');
            } else if (action.valeur === 0) {
                jouer(cible, 'anim-bloque');
                bulle(cible, 'Bloqué !', 'esquive');
            } else if (action.critique) {
                jouer(cible, 'anim-touche');
                jouer(el('arene'), 'anim-secousse');
                bulle(cible, 'Critique ! -' + action.valeur, 'critique');
            } else {
                jouer(cible, 'anim-touche');
                bulle(cible, '-' + action.valeur, 'degats');
            }
        }, 280);
    }

    function animerAction(action, etat) {
        const acteurEstJoueur = action.personnage_id === etat.joueur.id;
        const acteur = el(acteurEstJoueur ? 'avatar-joueur' : 'avatar-adversaire');
        const cible = el(acteurEstJoueur ? 'avatar-adversaire' : 'avatar-joueur');
        const tous = [acteur, cible];

        if (action.type in COUPS) {
            animerCoup(action, acteur, cible);
            return;
        }

        switch (action.type) {
            case 'soin':
            case 'soin_regeneration':
                jouer(acteur, 'anim-soin');
                bulle(acteur, '+' + action.valeur, 'soin');
                break;
            case 'parade':
                jouer(acteur, 'anim-garde');
                bulle(acteur, 'En garde !', 'info');
                break;
            case 'bouclier':
                jouer(acteur, 'anim-bouclier');
                bulle(acteur, 'Bouclier !', 'info');
                break;
            case 'regeneration':
                jouer(acteur, 'anim-soin');
                bulle(acteur, 'Régénération !', 'soin');
                break;
            case 'poison':
                jouer(acteur, 'anim-attaque');
                bulle(acteur, 'Poison !', 'info');
                setTimeout(() => {
                    jouer(cible, 'anim-poison');
                    bulle(cible, 'Empoisonné !', 'poison');
                }, 280);
                break;
            case 'degats_poison':
                jouer(acteur, 'anim-poison');
                bulle(acteur, '-' + action.valeur, 'poison');
                break;
            case 'pluie_de_fleches':
                banniere(action.description);
                tous.forEach((avatar) => { jouer(avatar, 'anim-touche'); bulle(avatar, '-' + action.valeur, 'degats'); });
                break;
            case 'benediction':
                banniere(action.description);
                tous.forEach((avatar) => { jouer(avatar, 'anim-soin'); bulle(avatar, '+' + action.valeur, 'soin'); });
                break;
            case 'fontaine':
                banniere(action.description);
                tous.forEach((avatar) => { jouer(avatar, 'anim-bouclier'); bulle(avatar, 'Rechargé !', 'info'); });
                break;
            case 'abandon':
                jouer(acteur, 'anim-abandon');
                bulle(acteur, 'Abandon', 'abandon');
                break;
        }
    }

    // Anime, dans l'ordre où elles ont été jouées, les lignes du journal pas encore vues.
    // Renvoie le nombre d'animations lancées.
    function animerNouvellesActions(etat) {
        const journal = etat.journal || [];
        const dejaVues = lireMemoire();
        ecrireMemoire(journal.length);

        // Première visite de ce combat : on mémorise sans animer
        if (dejaVues === null || journal.length <= dejaVues) {
            return 0;
        }

        // Le journal va de la plus récente à la plus ancienne : on prend le début et on le retourne
        const nouvelles = journal.slice(0, journal.length - dejaVues).reverse();
        nouvelles.forEach((action, index) => {
            setTimeout(() => animerAction(action, etat), index * DELAI_ENTRE_ANIMATIONS_MS);
        });

        return nouvelles.length;
    }

    function afficherFinDuCombat(etat, nombreAnimations) {
        const joueurGagne = etat.vainqueur === etat.joueur.nom;
        const gagnant = el(joueurGagne ? 'avatar-joueur' : 'avatar-adversaire');
        const perdant = el(joueurGagne ? 'avatar-adversaire' : 'avatar-joueur');
        // Après l'animation des dernières actions
        const delai = Math.max(0, nombreAnimations - 1) * DELAI_ENTRE_ANIMATIONS_MS + 900;
        setTimeout(() => {
            if (gagnant) gagnant.classList.add('vainqueur');
            if (perdant) perdant.classList.add('vaincu');
        }, delai);
    }

    // ---------------------------------------------------------------
    //  Mise à jour de la page
    // ---------------------------------------------------------------

    function majPage(etat) {
        const nombreAnimations = animerNouvellesActions(etat);

        majCombattant('joueur', etat.joueur);
        majCombattant('adversaire', etat.adversaire);
        majJournal(etat.journal || []);

        const termine = etat.statut === 'termine';
        const formulaire = el('form-actions');

        if (termine) {
            el('indicateur-tour').textContent = 'Combat terminé';
            el('texte-resultat').textContent = etat.vainqueur + ' remporte le combat !';
            el('resultat').hidden = false;
            afficherFinDuCombat(etat, nombreAnimations);
            if (formulaire) {
                formulaire.hidden = true;
            }
            arreter();
            return;
        }

        el('indicateur-tour').textContent = etat.mon_tour
            ? 'À vous de jouer !'
            : 'En attente de ' + etat.adversaire.nom + '…';

        if (formulaire) {
            ['btn-attaque', 'btn-attaque-puissante', 'btn-attaque-rapide', 'btn-parade'].forEach((id) => {
                if (el(id)) el(id).disabled = !etat.mon_tour;
            });
            el('btn-soin').disabled = !etat.mon_tour || !etat.soin_disponible;
            if (el('btn-competence')) {
                el('btn-competence').disabled = !etat.mon_tour || !etat.competence_disponible;
            }
            majRecharge('recharge-soin', etat.joueur.recharge_soin);
            majRecharge('recharge-competence', etat.joueur.recharge_competence);
        }
    }

    async function rafraichir() {
        try {
            const reponse = await fetch('index.php?page=etat_combat&id=' + encodeURIComponent(combatId), {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });
            const donnees = await reponse.json();

            if (!reponse.ok) {
                console.warn('[combat] Erreur du serveur :', donnees.erreur || reponse.status);
                return;
            }
            majPage(donnees);
        } catch (erreur) {
            console.warn('[combat] Réponse invalide de etat_combat :', erreur);
        }
    }

    function arreter() {
        if (minuterie !== null) {
            clearInterval(minuterie);
            minuterie = null;
        }
    }

    // Une première mise à jour tout de suite, puis toutes les 5 secondes
    rafraichir();
    minuterie = setInterval(rafraichir, INTERVALLE_MS);
});
