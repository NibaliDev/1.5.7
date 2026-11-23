import { Display } from './display.js';
import { History } from './history.js';


const display = document.getElementById('math-display');

let history = new History;
let current = new Display(history.getId());

const replaceForMathJs = {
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

function rakna(uttryck){
    for (let [fran, till] of Object.entries(replaceForMathJs)) {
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

    display.innerHTML = current.show(false);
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

function getCursorIndex(domNode, cursorOffset) {
    if (!domNode) return current._rad.length;

    let parentElement = domNode;
    if (domNode.nodeType === Node.TEXT_NODE) {
        parentElement = domNode.parentElement;
    }

    const tokenElement = parentElement.closest('p');

    if (tokenElement) {
        const tokenIndex = Number(tokenElement.dataset.index);
        if (cursorOffset === 0) return tokenIndex;
        return tokenIndex + 1;
    }

    if (domNode === display && cursorOffset === 0) {
        return 0;
    }

    return current._rad.length;
}


function addWithNormalKeyboard(event){
    const range = window.getSelection()?.getRangeAt(0);
    const start = getCursorIndex(range?.startContainer, range?.startOffset);
    const count = getCursorIndex(range?.endContainer, range?.endOffset) - start;

    console.log(range?.startOffset);

    if (event.inputType === 'insertText' && event.data) {
        event.preventDefault();

        current._rad.splice(start, count, event.data);
        displayHistory();

    }
    if (event.inputType === 'deleteContentBackward' && (count > 0 || start > 0)) {
        event.preventDefault();

        current._rad.splice(count ? start : start - 1, count || 1);
        displayHistory();
        console.log(display.innerHTML);
    }
}




function onClickHistoryItem(event){
    const clickedItem = event.target.closest('div[data-id]');
    const id = clickedItem.dataset.id;
    const data = history.getHistoryItemHL(id);
    
    if (data) {
        current.add(data);
        displayHistory();
    }
}












let mKeys = document.querySelectorAll('.m-key');

mKeys.forEach(knapp => {
    knapp.addEventListener('click', () => onBtn(knapp.dataset.val))
});


let historyTag = document.getElementById("history");

historyTag.addEventListener('click', (event) => onClickHistoryItem(event));


display.addEventListener('beforeinput', (event) => addWithNormalKeyboard(event));
