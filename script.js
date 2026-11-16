const display = document.getElementById('math-display');

let history = [];

// objekt med erättare för olika matematiska operationer så att math.js förstår
const ersatt = {
    'log(': 'log10(',
    'ln(': 'log(',
    'logb(': 'log(',
    'π': 'pi', 'φ': 'phi', 'τ': 'tau', '∞': 'Infinity', '√2': 'sqrt(2)',
    '≠': '!=', '≤': '<=', '≥': '>=', '°': ' deg',
    'nCr(': 'combinations(', 'nPr(': 'permutations(',
    'randInt(': 'randomInt(', 'rand(': 'random('
};

const alphabetArray = 'abcdefghijklmnopqrstuvwxyz'.split('');

function rakna(uttryck) {
    for (let [fran, till] of Object.entries(ersatt)) { // få objektets items i form av en array med arrayer inuti; loopa igenom arrayen
        uttryck = uttryck.split(fran).join(till); // byt ut så att math.js förstår
    }

    let svar = math.evaluate(uttryck); // räkna ut
    return math.format(svar, { precision: 12 }); // avrunda och skriv om till 10-expomemt om nödvändigt
}

function nasta(id) {
    if (id === ''){
        return 'a'; // säkerhet
    }
    const sista = id.at(-1); // hämta sista bokstaven

    if (sista !== 'z') {
        return id.slice(0, -1) + alphabetArray[alphabetArray.indexOf(sista) + 1]; // byt ut sista bokstaven mot den nästkommnade
    }
    return nasta(id.slice(0, -1)) + 'a'; // byt ut den näst sista bokstaven till den nästkommande; lägg till "a" på slutet
}

function getId() {
    if (history.length === 0) return 'a'; // returnera "a" om det är den första beräkningen
    return nasta(history[history.length - 1][0]); // om det inte är den första beräkningen, lista ut id:t
}

function displayHistory() {
    let historyTag = document.getElementById('history');

    historyTag.innerHTML = history.map(([id, input, output]) => // mappa alla items i history
        `<div>${id} ${input} = ${output}</div>`).join(''); // visa varje item med en div-tag genom template literals
}

function onBtn (knapp){
    const v = knapp.dataset.val;

    let VL = display.value;
    let HL;

    if (v === 'clear') {
        display.value = '';
    }
    else if (v === 'backspace'){
        display.value = display.value.slice(0, -1);
    }
    else if (v === 'enter'){
        try { HL = rakna(display.value); }
        catch { HL = 'Fel'; }

        display.value = "";
        history.push([getId(), VL, HL]); // uppdatera historiken
    }
    else{
        display.value += v;
    }

    displayHistory(); // uppdatera historik-displayen
}


let mKeys = document.querySelectorAll('.m-key');

mKeys.forEach(knapp => {
    knapp.addEventListener('click', () => onBtn(knapp))
});

