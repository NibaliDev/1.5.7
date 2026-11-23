export class Display{
    constructor(id) {
        this.id = id;
        this._rad = [];
        this.hue = this.getHue();
    }

    getHue() {
        const cleanId = String(this.id).toLowerCase().trim();
        let num = 0;

        for (let i = 0; i < cleanId.length; i++) {
            num = num * 26 + (cleanId.charCodeAt(i) - 96);
        }

        const hue = (num * 137.508) % 360;
        return `hsl(${hue}, 70%, 45%)`;
    }


    show(dataVisible = true){     
        

        const htmlString = this._rad.map((item, index) => {
            console.log(this._rad);
            if (Array.isArray(item)){
                const [hue, HL, id] = item;

                if (!dataVisible){
                    return `<p style="color: ${hue};">${id}</p>`;
                }
                else{
                    return `<p style="color: ${hue};" data-index="${index}">${HL}</p>`;
                }
                
            }

            return `<p style="color: ${this.hue};" data-index="${index}">${item}</p>`;
        }).join('');

        return htmlString;

    }

    showId(){
        return `<p style="color: ${this.hue};">${this.id}</p>`;
    }

    get rad(){
        return this._rad.map(item => {
            if (Array.isArray(item)) {
                return item[1];
            }
            return item;
        }).join("");
    }

    add(value){
        this._rad.push(value);
    }

    backspace(){
        this._rad.pop();
    }

    clear(){
        this._rad = [];
    }
}
