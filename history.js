export class History{
    constructor(id) {
        this.items = [];
        this.alphabetArray = 'abcdefghijklmnopqrstuvwxyz'.split('');
    }

    show(){
        const value = this.items.map(([displayObj, output]) =>
        `<div id="${displayObj.id}" data-id="${displayObj.id}">${displayObj.showId()} ${displayObj.show()} = ${output}</div>`
        ).join('');

        return value;
    }

    next(id){
        if (id === ''){
            return 'a';
        }
        const sista = id.at(-1);

        if (sista !== 'z') {
            return id.slice(0, -1) + this.alphabetArray[this.alphabetArray.indexOf(sista) + 1];
        }
        return this.next(id.slice(0, -1)) + 'a';
    }

    clear(){
        this.items = [];
    }

    getId(){
        if (this.items.length === 0) return 'a';

        const lastDisplayObj = this.items[this.items.length - 1][0];
        return this.next(lastDisplayObj.id);
    }

    getHistoryItemHL(id){
        for (let item of this.items){
            if (item[0].id === id){
                return [item[0].hue, item[1], id]
            }
    }}

    add(value){
        this.items.push(value);
    }


}