import { Display } from './display.js';
import { History } from './history.js';
import { calculate, calculationString } from './calculate.js';
import { draw } from './plot.js';
import { save, load, remove } from './save.js';

const HISTORY_KEY = 'kalkylator-history';
const AI_KEY = 'kalkylator-ai-chat';

const display = document.getElementById('math-display');

const history = new History;
let current = new Display(history.getId());

function saveHistory(){
    save(HISTORY_KEY, {
        items: history.items.map(([row, out]) => ({ id: row.id, row: row._rad, out })),
        currentRad: current._rad
    });
}

function loadHistory(){
    const data = load(HISTORY_KEY);
    if (!data) return;

    history.items = data.items.map(({ id, row, out }) => {
        const newDisplay = new Display(id);
        newDisplay._rad = row;
        return [newDisplay, out];
    });

    current = new Display(history.getId());
    current._rad = data.currentRad ?? [];

    displayContent();
}

function displayContent(){
    let historyTag = document.getElementById('history');

    historyTag.innerHTML = history.show();

    display.innerHTML = current.show(false);

    saveHistory()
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
        try { HL = calculate(current.rad); }
        catch { HL = 'Fel'; }

        history.add([current, HL]);
        current = new Display(history.getId());
    }
    else{
        current.add(v);
        console.log(v);
    }

    displayContent();
}

function setCursorToEnd(element) {
    const range = document.createRange();
    range.selectNodeContents(element);

    range.collapse(false);

    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);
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
        displayContent();
        setCursorToEnd(display);
    }
    if (event.inputType === 'deleteContentBackward' && (count > 0 || start > 0)) {
        event.preventDefault();

        current._rad.splice(count ? start : start - 1, count || 1);
        displayContent();
        setCursorToEnd(display);
    }
}

function onClickHistoryItem(event){
    const clickedItem = event.target.closest('div[data-id]');
    const id = clickedItem.dataset.id;
    const data = history.getHistoryItemHL(id);
    
    if (data) {
        current.add(data);
        displayContent();
    }
}

export function getCalcContext(){
    return {
        history: history.items.map(([row, out]) => `${row.id}: ${row.rad} = ${out}`),
        current: current.rad
    }
}

function init(){
    loadHistory()

    let clearLocalStorage = document.getElementById('clearLocalStorage');
    clearLocalStorage.addEventListener('click', () => { remove(HISTORY_KEY); remove(AI_KEY); displayContent(); });

    let clearHistoryBtn = document.getElementById('clearHistoryBtn');
    clearHistoryBtn.addEventListener('click', () => { history.clear(); displayContent(); });

    

    let plotBtn = document.getElementById('plotBtn');
    plotBtn.addEventListener('click', () => draw(calculationString(current.rad)));


    let mKeys = document.querySelectorAll('.m-key');

    mKeys.forEach(knapp => {
        knapp.addEventListener('click', () => onBtn(knapp.dataset.val))
    });

    let historyTag = document.getElementById("history");

    historyTag.addEventListener('click', (event) => onClickHistoryItem(event));


    display.addEventListener('beforeinput', (event) => addWithNormalKeyboard(event));
}

window.onload = init;