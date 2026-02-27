// mapping of digits to active segment indices
const segments = {
    0: [0,1,2,3,4,5],
    1: [1,2],
    2: [0,1,6,4,3],
    3: [0,1,6,2,3],
    4: [5,6,1,2],
    5: [0,5,6,2,3],
    6: [0,5,4,3,2,6],
    7: [0,1,2],
    8: [0,1,2,3,4,5,6],
    9: [0,1,2,3,5,6]
};

// create seven span elements inside digit container if not already present
function initDigits() {
    for (let i = 1; i <= 6; i++) {
        const el = document.getElementById('digit' + i);
        if (el && el.children.length === 0) {
            el.classList.add('digit');
            for (let s = 0; s < 7; s++) {
                const span = document.createElement('span');
                span.className = 'seg' + s;
                el.appendChild(span);
            }
        }
    }
}

function setDigit(el, num) {
    const active = segments[num] || [];
    // clear all
    Array.from(el.children).forEach(span => span.classList.remove('active'));
    // add active
    active.forEach(i => {
        const span = el.querySelector('.seg' + i);
        if (span) span.classList.add('active');
    });
}

function updateClock() {
    const now = new Date();
    const time = now.toTimeString().slice(0,8).split(':'); // [HH,MM,SS]
    // ensure digits exist
    initDigits();
    // set each pair
    const digits = [document.getElementById('digit1'), 
                    document.getElementById('digit2'),
                    document.getElementById('digit3'), 
                    document.getElementById('digit4'),
                    document.getElementById('digit5'), 
                    document.getElementById('digit6')];
    let idx = 0;
    time.forEach(group => {
        group.split('').forEach(ch => {
            const n = parseInt(ch, 10);
            setDigit(digits[idx++], isNaN(n) ? 0 : n);
        });
    });
    // blink colons
    const col = (now.getSeconds() % 2) ? 1 : 0;
    document.querySelectorAll('.colon').forEach(c => c.style.opacity = col);
}

setInterval(updateClock, 1000);
updateClock();