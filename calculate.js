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


export function calculationString(uttryck){
    for (let [fran, till] of Object.entries(replaceForMathJs)) {
        uttryck = uttryck.split(fran).join(till);
    }

    return uttryck
}

export function calculate(uttryck){
    uttryck = calculationString(uttryck);

    let svar = math.evaluate(uttryck);

    if (typeof svar === 'number' && Math.abs(svar) < 1e-12) {
        svar = 0;
    }

    return math.format(svar, { precision: 12 });
}
