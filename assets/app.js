import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');


function initialiserAnimations() {
    const mouvementReduit = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (mouvementReduit || !('IntersectionObserver' in window)) {
        return;
    }

    const sections = document.querySelectorAll(
        '.prestations, .engagements, .realisations, ' +
        '.temoignages, .contact-accueil'
    );

    const observateur = new IntersectionObserver((entrees) => {
        entrees.forEach((entree) => {
            if (!entree.isIntersecting) {
                return;
            }

            entree.target.classList.add('section-apparition');
            observateur.unobserve(entree.target);
        });
    }, {
        threshold: 0.1
    });

    sections.forEach((section) => observateur.observe(section));
}

document.addEventListener('turbo:load', initialiserAnimations);