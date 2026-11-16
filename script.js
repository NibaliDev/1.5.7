const display = document.getElementById('math-display');


function onBtn (knapp){
    const v = knapp.dataset.val;

    if (v === 'clear'){
        display.value = '';
    }
    else if (v === 'backspace') {
        display.value = display.value.slice(0, -1);
    }
    
    else display.value += v;

}


let mKeys = document.querySelectorAll('.m-key');

mKeys.forEach(knapp => {
    knapp.addEventListener('click', () => onBtn(knapp))
});