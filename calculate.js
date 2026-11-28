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

    const origSin = math.sin;
    const origCos = math.cos;
    const origTan = math.tan;

    const EPS = 1e-12;
    const nearInt = (k) => Math.abs(k - Math.round(k)) < EPS;

    math.import({
        sin: (x) => (typeof x === 'number' && nearInt(x / Math.PI)) ? 0 : origSin(x),
        tan: (x) => (typeof x === 'number' && nearInt(x / Math.PI)) ? 0 : origTan(x),
        cos: (x) => (typeof x === 'number' && nearInt(x / Math.PI - 0.5)) ? 0 : origCos(x)
    }, { override: true });

    let svar = math.evaluate(uttryck);

    return math.format(svar, { precision: 12 });
}
