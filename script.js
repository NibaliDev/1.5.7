import { Display } from './display.js';
import { History } from './history.js';


const display = document.getElementById('math-display');

let history = new History;
let current = new Display(history.getId());

const ersattForMathJs = {
    'log(': 'log10(',
    'ln(': 'log(',
    'logb(': 'log(',
    'π': 'pi', 'φ': 'phi', 'τ': 'tau', '∞': 'Infinity', '√2': 'sqrt(2)',
    '≠': '!=', '≤': '<=', '≥': '>=', '°': ' deg',
    'nCr(': 'combinations(', 'nPr(': 'permutations(',
    'randInt(': 'randomInt(', 'rand(': 'random('
};

const alphabetArray = 'abcdefghijklmnopqrstuvwxyz'.split('');
const numbers = '0123456789'.split('');

function rakna(uttryck) {
    for (let [fran, till] of Object.entries(ersattForMathJs)) {
        uttryck = uttryck.split(fran).join(till);
    }

    let svar = math.evaluate(uttryck);

    if (typeof svar === 'number' && Math.abs(svar) < 1e-12) {
        svar = 0;
    }

    return math.format(svar, { precision: 12 });
}

function displayHistory() {
    let historyTag = document.getElementById('history');

    historyTag.innerHTML = history.show();

    display.innerHTML = current.show();
}

function onBtn (knapp){
    const v = knapp;

    let VL = current.rad;
    let HL;

    if (v === 'clear') {
        current.clear();
    }
    else if (v === 'backspace'){
        current.backspace();
    }
    else if (v === 'enter'){
        try { HL = rakna(current.rad); }
        catch { HL = 'Fel'; }

        history.add([current, HL]);
        current = new Display(history.getId());
    }
    else{
        current.add(v);
    }

    displayHistory();
}

function keyDown(event){
    let key = event.key;
    if (key in numbers){
        onBtn(event.key);
    }
    else if (key == "Enter"){
        onBtn("enter");
    }
}


function onClickHistoryItem(event){
    const clickedItem = event.target.closest('div[data-id]');
    const id = clickedItem.dataset.id;
    const HL = history.getHistoryItemHL(id);
    
    if (HL) {
        current.add(HL);
        displayHistory();
    }
}


let mKeys = document.querySelectorAll('.m-key');

mKeys.forEach(knapp => {
    knapp.addEventListener('click', () => onBtn(knapp.dataset.val))
});


let historyTag = document.getElementById("history");

historyTag.addEventListener('click', (event) => onClickHistoryItem(event));


document.addEventListener("keydown", (event) => keyDown(event));
