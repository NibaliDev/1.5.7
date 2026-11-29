# 1.5.7

## Bakgrund till vad jag har byggt
Syftet med att lösa uppgiften på det här sättet var att lösa ett för mig eget problem. Vid komplexa beräkningar i matematik eller fysik visar sig tydligt Texas TI-84:s brister. När beräkningarna blir så långa att uträkningen behöver wrapas, är risken  för slarvfel betydlig. Det är dessutom mycket mödosamt när t.ex. en fysikuppgift kräver många olika variabler att ha koll på. Texas TI-84 har stöd för att spara uträknade värden i variabler, men systemet kräver flera klick och UX är förhållandevis dålig. Av denna anledning ville jag ta tillfället i akt och försöka bygga en bättre lösning, med all funktionalitet som kan tänkas vara nödvändig, men mycket bättre UX.

## Features och förbättringspotential

### Tangentbord
Tangentbordet innehåller 19 räknesätt och 103 matematiska funktioner. Detta ska täcka alla räknesätt matematik- och fysikstudier på gymnasie- och unviersitetsivå kräver. De vanligaste räknesätten och funktionerna finns samlade i "Grund"; det tangentbord som är öppet som standard. Resterande räknesätt och funktioner är sorterade under ihopfällbara rubriker; på så vis organiseras allt på ett snyggt sätt.

### Inputruta
Det grafiska tangentbordet och datorns eget tangentbord fungerar som gränssnitt för att addera värden och räknesätt/ funktioner till inputrutan. Sådant som adderas från något av dessa två gränssnitt får en färgkodning av en ID-baserad färg, där ID:t är kopplat till den aktiva uträkningen. När en uträkning exekveras rensas inputfielden och uträkningen sparas i historiken (se Historik).

De delar av en uträkning som är tagna från variabler i historiken (se Historik), har samma ID-baserade färg som hör till ID:t av den uträkningen.
#### Förbättringspotential
- Möjligen göra lite större
- Kunna addera värden varsomhelst med det grafiska tangentbordet och med historiken. Hann inte pga. kom på detta precis innan jag skulle lämna in. Kan dock fixa i efterhand om du vill, och återanvända addWithNormalKeyBoard och getCursorIndex.

### Historik
Uträkningar som har exekverats sparas inuti historik. Under rubriken "Historik" historiska uträkningar i ett eget kort, innehållande uträkningens alfabetiska ID, samt V.L. H.L.

Historiken fungerar även som ett tredje gränssnitt för att addera värden i den aktiva uträkningen. Om användaren trycker på ett uträkningsblock i historiken, kommer en konstant med uträkningsblockets ID och ID-baserade färg att adderas till den aktiva uträkningen.

#### Knapp för att rensa historik
En knapp, om vilken användaren trycker på, rensar historiken.

### ID och ID-baserad färg
#### ID
Varje uträkningsinstans får tilldelat ett alfabetiskt ID enligt följande ordning: a, b, c, ..., aa, ab, ac, ...

#### ID-baserad färg
En enkel algoritm används för att omvandla ett ID till en hsl-färg.

### Graf
Denna feature har inputrutan som gränssnitt. Om användaren trycker på knappen "plot", kommer en funktion att plottas enligt y = {vad som står i inputrutan}.

#### Obervera
Det förutsätts att {vad som står i inputrutan} innehåller 0 eller 1, och max 1, variabel (t.ex. x, y eller z). Konstanter från historiken inte räknas som varaibler.

#### Förbättringspotential
- Visa vilken funktion som plottas under rubrike "Graf"
- Historik för plottar, och funktionalitet för att spara graf(er) i localStorage
- Möjlighet att plotta flera funktioner samtidigt och anpassa en funktion efter en tabell

### AI
Denna feature har sin egen inputruta som gränssnitt. Den är hittils byggd som en traditionell chatbot med kontext av tidigare frågor och svar, den aktiva beräkningen, och historiska beräkningar. I denna version är används grok-4.7 som LLM (pga. billig och jag hade några extra API-credits där).

#### Förbättringspotential
- Lägg till kontext om hur funktionen (och i framtiden funktionerna) som plottas ser ut.

### Lagring
Den aktiva uträkningen i inputrutan, historiska uträkningar, och konversationer med AI, sparas automatiskt i localStorage. Varje gång sidan laddar om, laddas data från localStorage in igen.

#### Knapp för att rensa lagring
En röd knapp, om vilken användaren trycker på, rensar localStorage.


## Arbetsgång och stack

### Verktyg

Jag använde VS Code som text editor, tillägget Live Server i VS Code under tidig utveckling för att köra och testa webbsidan, och XAMPP när jag började använda PHP som backend för AI-feauturen.

#### Claude och Googlesökningar
För att vara helt transparent vill jag redovisa att Claude och Googlesökningar har använts för följande:
- Skapa div-tags för alla knappar i tangentbordet. Jag ansåg detta rättfärdigat då lärandet av detta hade varit infinitdecimalt, men tiden varit väldigt stor.
- Hjälp vid debuggning av AI-knappen (fel adress), skrivmarkören som hoppade, sin(π) och webbläsarens cache (se "Problem jag stötte på och hur jag löste dem" nedan)
- Skapa svg för appens custom cursor.
- För viss syntax för dependencies och saker jag har byggt tidigare men inte kom ihåg detaljerna i, har jag använt googlesökningar (dependencies egna docs, w3schools och liknande), inklusive Googles AI-överblick. Ibland har jag nöjt mig med dess svar.

Vad Claude och Googlesökningar inte har använts till:
- Bygga appens arkitektur
- Generera hela funktioner från grunden (stora som små)
- Skriva reflektionen

### HTML
Ett HTML-dokument som innehållar alla nödvändiga taggar för strukturen. Alla taggar för tangent borde genererades, liksom tidigare nämnt, av Claude. Det är det ända hela kodstycket där jag har gjort på det viset.

### CSS
CSS:en har växt fram allteftersom för att tillgodose nya funktioner. Ändå fram till slutet av projektet skrev jag CSS:en så att den nätt och jämnt löste sin uppgift. Detta hade som konsekvens att den i mitten av projektet var den väldit oorganiserad. I slutet löste jag detta genom att döpa om klasser, ta bort överbliven kod, och göra om displaystrukturen.

CSS hade endast som uppgift att tillgodose en bra UX. Med UX menar jag inte en särskilt snygg design, bara en funktionell design. Det viktiga är att den ska vara så enkel att använda som möjligt. Därför har fokus mer legat på displaystrukturen och en dynamisk design, snarare än snygga färger, osv.

#### Displaystruktur
**Följande är hur jag har tänkt kring displaystrukturen:**

Layouten bygger på flexbox och grid: body är en flex-behållare med flex-wrap så att delarna bryts när skärmen blir smal, och räknaren och historiken ligger i ett grid med två kolumner. Tangentbordet består av rader (.math-row) som är flexbehållare där varje knapp har flex: 1, textstorleken skalar med clamp(), och displayen och historikkorten använder flex-wrap så att långa uttryck bryts till nästa rad i stället för att svämma över. Graf och AI-panel ligger under varandra på små skärmar och bredvid varandra från 500 px med hjälp av en media query, och tangentbordet blir kompaktare under 480 px.

### PHP
PHP behövdes som backend till AI-funktionen. Av säkerhetsskäl måste
anropet till AI-tjänsten ske på servern, så att API-nyckeln inte syns i
webbläsaren. Nyckeln ligger i en `.env`-fil som är undantagen i `.gitignore`.

Jag är mer van vid node.js-baserade frameworks, men valde PHP därför att jag har byggt med det tidigare i den här kursen. I stort sett använde jag liknande kod som den jag hade i OllesAB-projektet för dess AI-feature. Det jag i huvudsak ändrade var att köra PHP-funktionen asynkront (i JS:en), för att inte resten av sidan skulle frysa under tiden man väntar på svar.

### JS
All JavaScript började i en enda fil, `script.js`. När appen växte med
historik, graf, AI och sparande blev filen för stor och svår att överblicka,
så jag delade upp den i ES-moduler. Varje modul fyller ett tydligt syfte: `display.js` och `history.js` är klasserna för uttrycket och historiken, `calculate.js` räknar med hjälp av biblioteket math.js, `plot.js` ritar grafen med function-plot, `save.js` sparar i `localStorage` och `script.js` knyter ihop de andra och kopplar knapparna till rätt funktion.

Alla knappar i tangentbordet använder samma funktion, `onBtn`, som läser
knappens `data-val`. Därför behöver jag inte en egen funktion per knapp,
trots att det finns över 200 knappar. Displayen är ett `contenteditable`-fält,
så man kan skriva med både knapparna och det vanliga tangentbordet. För att
hämta svar från AI:n använder jag `fetch` med `async/await`, så att sidan inte
fryser medan man väntar.

## Problem jag stötte på och hur jag löste dem
I princip allt som inte nämnts här har gått rätt smidigt. Jag tror att den huvudsakliga anledningen till det är att jag ganska tidigt började jag strukturera koden tydligt och dela in i ES-moduler.

**Markören hoppade till vänster.** 
När jag skrev med vanligt tangentbord
flyttades markören till början av fältet efter varje tecken. Orsaken var att
jag byggde om hela displayen med `innerHTML` efter varje tangenttryck, så att
noden som markören satt i försvann. Jag löste det genom att sätta tillbaka
markören i slutet av displayen direkt efter varje uppdatering, med
Selection- och Range-API:erna.

**`sin(π)` blev inte 0.**
Svaret blev ett mycket litet tal (ca 1,2·10⁻¹⁶)
eftersom datorer räknar med float och π lagras som en approximation.
Jag lösa detta genom att avrunda trigonometrifunktionerna, så att andra små tal inte
avrundas bort av misstag.

**AI-svaret blev en Cloudflare-sida.**
I stället för ett svar från vad jag trodde var Groks API fick
jag en sida som sa att jag var blockerad. Jag hade anropat xAI:s webbplats i
stället för deras API. Jag rättade adressen och därefter fungerade det.

**Cachen.**
Flera gånger såg det ut som att mina ändringar inte fungerade, men
webbläsaren använde en gammal kopia av filerna. Efter det har jag
kryssat i "Disable cache" i utvecklarverktygen när jag arbetar.

**Layout på mobil.** 
På små skärmar överlappade grafen AI-panelen och
knapparna blev för trånga. Jag byggde om layouten med flexbox och `flex-wrap`
så att delarna hamnar under varandra när det inte finns plats, och använde
media queries för att göra tangentbordet mer kompakt på små skärmar.

**Lärdomar**
Många av felen var små (ett fel namn, en gammal fil, en fel
adress) men tog tid att hitta. Att läsa felmeddelandena i konsolen och
kontrollera en sak i taget gick snabbare än att gissa.
