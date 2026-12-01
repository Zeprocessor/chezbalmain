/**
 * Animations festives de la boutique.
 *
 * Le thème est choisi dans Admin → Animations ; la mise en page
 * rend alors <canvas data-festive="..."> et ce fichier dessine les particules.
 * Volontairement léger : un seul canvas, peu de particules, en pause quand
 * l'onglet est masqué, et désactivable par le visiteur.
 */

const STORAGE_KEY = 'festive-off';

// Couleurs de la marque
const INK = '#0B1320';
const NAVY = '#1F2A44';
const TAUPE = '#C7B8A6';
const TERRACOTTA = '#B46A55';

const rand = (min, max) => min + Math.random() * (max - min);
const pick = (list) => list[Math.floor(Math.random() * list.length)];

/**
 * Chaque thème décrit : la densité, comment créer une particule et comment la dessiner.
 * `direction` vaut 1 (tombe) ou -1 (monte).
 */
const THEMES = {
    snow: {
        density: 1,
        direction: 1,
        create: () => ({ size: rand(1.5, 4.5), speed: rand(0.4, 1.3), sway: rand(0.3, 1), alpha: rand(0.55, 0.95) }),
        draw(ctx, p) {
            ctx.globalAlpha = p.alpha;
            ctx.beginPath();
            ctx.arc(0, 0, p.size, 0, Math.PI * 2);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            // Liseré sombre : le flocon reste visible sur le fond clair du site
            ctx.lineWidth = 0.8;
            ctx.strokeStyle = 'rgba(31, 42, 68, 0.35)';
            ctx.stroke();
        },
    },

    confetti: {
        density: 0.8,
        direction: 1,
        colors: [TERRACOTTA, NAVY, TAUPE, INK],
        create() {
            return { size: rand(5, 10), speed: rand(0.9, 2.2), sway: rand(0.5, 1.6), alpha: rand(0.75, 1), color: pick(this.colors), spin: rand(-0.08, 0.08), flip: rand(0.03, 0.09) };
        },
        draw(ctx, p) {
            ctx.globalAlpha = p.alpha;
            ctx.rotate(p.angle);
            // L'écrasement vertical imite le papier qui tourne sur lui-même
            ctx.scale(1, Math.cos(p.life * p.flip));
            ctx.fillStyle = p.color;
            ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
            if (p.color === '#ffffff') {
                ctx.lineWidth = 0.6;
                ctx.strokeStyle = 'rgba(31, 42, 68, 0.3)';
                ctx.strokeRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
            }
        },
    },

    stars: {
        density: 0.55,
        direction: 1,
        colors: [TERRACOTTA, TAUPE, NAVY],
        create() {
            return { size: rand(4, 9), speed: rand(0.25, 0.7), sway: rand(0.2, 0.6), alpha: 1, color: pick(this.colors), twinkle: rand(0.02, 0.06) };
        },
        draw(ctx, p) {
            ctx.globalAlpha = 0.35 + 0.65 * Math.abs(Math.sin(p.life * p.twinkle));
            ctx.fillStyle = p.color;
            // Étoile à quatre branches
            const s = p.size;
            const c = s * 0.22;
            ctx.beginPath();
            ctx.moveTo(0, -s);
            ctx.quadraticCurveTo(c, -c, s, 0);
            ctx.quadraticCurveTo(c, c, 0, s);
            ctx.quadraticCurveTo(-c, c, -s, 0);
            ctx.quadraticCurveTo(-c, -c, 0, -s);
            ctx.fill();
        },
    },

    hearts: {
        density: 0.45,
        direction: -1,
        colors: [TERRACOTTA, '#96503D', TAUPE],
        create() {
            return { size: rand(6, 13), speed: rand(0.5, 1.2), sway: rand(0.4, 1.1), alpha: rand(0.5, 0.9), color: pick(this.colors) };
        },
        draw(ctx, p) {
            ctx.globalAlpha = p.alpha;
            ctx.fillStyle = p.color;
            const s = p.size;
            ctx.beginPath();
            ctx.moveTo(0, s * 0.9);
            ctx.bezierCurveTo(-s * 1.3, -s * 0.1, -s * 0.6, -s, 0, -s * 0.35);
            ctx.bezierCurveTo(s * 0.6, -s, s * 1.3, -s * 0.1, 0, s * 0.9);
            ctx.fill();
        },
    },
};

// Fête nationale : mêmes confettis, aux couleurs du drapeau ivoirien
THEMES.ivoire = { ...THEMES.confetti, colors: ['#F77F00', '#ffffff', '#009E60'] };

function isOff() {
    try {
        return localStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {
        return false;
    }
}

function setOff(off) {
    try {
        off ? localStorage.setItem(STORAGE_KEY, '1') : localStorage.removeItem(STORAGE_KEY);
    } catch (e) {
        // Stockage indisponible (navigation privée) : le choix vaut pour la page en cours
    }
}

/**
 * @param {HTMLCanvasElement} canvas
 * @param {object} theme
 * @param {boolean} preview true pour l'aperçu de l'admin : le canvas garde sa propre taille
 *                          et ignore le choix « animations coupées » du visiteur
 */
function startFestive(canvas, theme, preview = false) {
    const ctx = canvas.getContext('2d');
    let width = 0;
    let height = 0;
    let particles = [];
    let frame = null;

    const spawn = (anywhere) => {
        const p = theme.create();
        p.x = rand(0, width);
        // Au démarrage les particules sont déjà réparties ; ensuite elles entrent par un bord
        p.y = anywhere ? rand(0, height) : (theme.direction === 1 ? -20 : height + 20);
        p.angle = rand(0, Math.PI * 2);
        p.life = rand(0, 1000);
        p.spin = p.spin ?? 0;
        return p;
    };

    const resize = () => {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = preview ? canvas.clientWidth : window.innerWidth;
        height = preview ? canvas.clientHeight : window.innerHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);

        // Densité proportionnelle à la largeur, plafonnée pour rester discret et fluide
        // (l'aperçu de l'admin est petit : on y garde assez de particules pour juger l'effet)
        const count = Math.round((preview ? 40 : Math.min(70, width / 22)) * theme.density);
        particles = Array.from({ length: count }, () => spawn(true));
    };

    const tick = () => {
        ctx.clearRect(0, 0, width, height);

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            p.life += 1;
            p.y += p.speed * theme.direction;
            p.x += Math.sin(p.life * 0.02) * p.sway;
            p.angle += p.spin;

            if (p.y > height + 24 || p.y < -24) {
                particles[i] = spawn(false);
                continue;
            }

            ctx.save();
            ctx.translate(p.x, p.y);
            theme.draw(ctx, p);
            ctx.restore();
        }

        frame = requestAnimationFrame(tick);
    };

    const play = () => {
        if (frame === null) {
            canvas.hidden = false;
            frame = requestAnimationFrame(tick);
        }
    };

    const stop = (hide) => {
        if (frame !== null) {
            cancelAnimationFrame(frame);
            frame = null;
        }
        if (hide) {
            ctx.clearRect(0, 0, width, height);
            canvas.hidden = true;
        }
    };

    resize();
    window.addEventListener('resize', resize);

    // Inutile de dessiner dans un onglet que personne ne regarde
    const onVisibility = () => {
        if (document.hidden) {
            stop(false);
        } else if (preview || !isOff()) {
            play();
        }
    };
    document.addEventListener('visibilitychange', onVisibility);

    const destroy = () => {
        stop(true);
        window.removeEventListener('resize', resize);
        document.removeEventListener('visibilitychange', onVisibility);
    };

    return { play, stop, destroy };
}

function initFestive() {
    const canvas = document.querySelector('canvas[data-festive]');
    const theme = canvas && THEMES[canvas.dataset.festive];

    if (!theme) {
        return;
    }

    const toggle = document.querySelector('[data-festive-toggle]');

    // Respect du réglage système « réduire les animations » : rien ne bouge, pas de bouton
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        canvas.hidden = true;
        return;
    }

    const animation = startFestive(canvas, theme);

    const sync = () => {
        const off = isOff();
        off ? animation.stop(true) : animation.play();

        if (toggle) {
            toggle.style.display = '';
            toggle.setAttribute('aria-pressed', off ? 'false' : 'true');
            toggle.setAttribute('aria-label', off ? 'Activer l\'animation festive' : 'Désactiver l\'animation festive');
            toggle.title = toggle.getAttribute('aria-label');
            toggle.classList.toggle('opacity-50', off);
        }
    };

    toggle?.addEventListener('click', () => {
        setOff(!isOff());
        sync();
    });

    sync();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFestive);
} else {
    initFestive();
}

/**
 * Aperçu utilisé par la page Admin → Animations : joue un thème dans un canvas donné.
 * Un nouvel appel sur le même canvas remplace l'animation précédente ; 'none' l'arrête.
 */
window.festivePreview = (canvas, themeName) => {
    canvas._festive?.destroy();
    canvas._festive = null;

    const theme = THEMES[themeName];

    if (theme) {
        canvas._festive = startFestive(canvas, theme, true);
        canvas._festive.play();
    }
};
