function setupScene(scene) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const pause = scene.querySelector('[data-pause]');
    const lights = scene.querySelectorAll('[data-light]');
    let automatic = true;
    let timer;

    function light(night) {
        scene.classList.toggle('night', night);
        for (const button of lights) {
            button.setAttribute('aria-pressed', String(night === (button.dataset.light === 'night')));
        }
    }

    function sync() {
        clearInterval(timer);
        const paused = scene.classList.contains('paused');
        pause.textContent = paused ? 'Riprendi' : 'Pausa';
        if (!paused && automatic && !document.hidden) {
            timer = setInterval(() => light(!scene.classList.contains('night')), 20000);
        }
    }

    for (const button of lights) {
        button.addEventListener('click', () => {
            automatic = false;
            light(button.dataset.light === 'night');
            sync();
        });
    }
    pause.addEventListener('click', () => {
        scene.classList.toggle('paused');
        sync();
    });
    function motion() {
        scene.classList.toggle('paused', reduced.matches);
        sync();
    }
    reduced.addEventListener('change', motion);
    document.addEventListener('visibilitychange', sync);
    motion();
    scene.querySelector('[data-controls]').hidden = false;
    scene.classList.add('animated');
}

// Senza JavaScript le ancore rimandano alle schede complete.
function selectPanel(root, links, panels, update) {
    const select = id => {
        for (const link of links) link.setAttribute('aria-current', String(link.hash === '#' + id));
        for (const panel of panels) panel.hidden = panel.id !== id;
        update?.(id);
    };
    for (const link of links) {
        link.addEventListener('click', event => {
            event.preventDefault();
            select(link.hash.slice(1));
        });
    }
    const current = [...links].find(link => link.hash === location.hash)
        ?? root.querySelector('a[aria-current="true"]');
    select(current.hash.slice(1));
}

function setupQuiz(quiz) {
    const questions = [...quiz.querySelectorAll('[data-question]')];
    const summary = quiz.querySelector('[data-score]');
    let score = 0;
    function start() {
        score = 0;
        summary.hidden = true;
        questions.forEach((question, index) => {
            question.hidden = index !== 0;
            question.querySelector('details').hidden = true;
            question.querySelector('[role=status]').textContent = '';
            question.querySelector('[data-next]').hidden = true;
            question.querySelectorAll('.option').forEach(button => {
                button.hidden = false;
                button.disabled = false;
            });
        });
    }

    questions.forEach((question, index) => {
        const next = question.querySelector('[data-next]');
        const buttons = question.querySelectorAll('.option');
        for (const option of buttons) {
            option.addEventListener('click', () => {
                const correct = option.hasAttribute('data-correct');
                if (correct) score++;
                for (const button of buttons) button.disabled = true;
                const solution = question.querySelector('details').lastChild.textContent;
                question.querySelector('[role=status]').textContent = (correct ? 'Esatto. ' : 'Risposta errata. ') + solution;
                next.hidden = false;
                next.focus();
            });
        }
        next.addEventListener('click', () => {
            question.hidden = true;
            const target = questions[index + 1] ?? summary;
            if (target === summary) summary.querySelector('h2').textContent = score + ' su ' + questions.length;
            target.hidden = false;
            target.querySelector('h2').focus();
        });
    });
    quiz.querySelector('[data-restart]').addEventListener('click', () => {
        start();
        questions[0].querySelector('h2').focus();
    });
    start();
}

const scene = document.querySelector('[data-scene]');
if (scene) setupScene(scene);
const cycles = document.querySelector('[data-cycles]');
if (cycles) {
    selectPanel(cycles.querySelector('[data-picker]'), cycles.querySelectorAll('[data-picker] a'),
        cycles.querySelectorAll('[data-cycle]'), id => {
            for (const item of cycles.querySelectorAll('[data-month]')) item.hidden = item.dataset.month !== id;
        });
}
const island = document.querySelector('.island');
if (island) selectPanel(island, island.querySelectorAll('[data-spot]'), document.querySelectorAll('[data-place]'));
const quiz = document.querySelector('[data-quiz]');
if (quiz) setupQuiz(quiz);
