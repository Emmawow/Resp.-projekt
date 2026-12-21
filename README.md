# Resp.-projekt WIP

## Idéabstrakt

Denna artefakt består av en hemsida som presenterar en fiktiv Minecraft-server där besökare kan hitta server adressen och delta i olika tävlingar och spelvärldar. Hemsidan presenterar servern och dess medlemmar som jobbar för att servern ska fungera, samt en medlems-räknare som visar totala medlemmar. Besökare kan även titta på vilka minigames som finns att göra i servern. Utöver detta kan man se nuvarande aktiviteter och event på servern, och längst ned skicka in ett intresseformulär för att få komma in på servern. Dessa komponenter byggs upp med hjälp av HTML5, CSS, ECMA-script samt en mindre PHP-kod för datahanteringen.

Hemsidan arbetar för att lösa problematik inom tillhörighet och social gemenskap, inriktat mot de som är spelintresserade och söker en välkomnande grupp att umgås med. Tydlig information på hemsidan innebär att tröskeln för kontakt är låg, minigames och event skapar en sammanhållning, och intresseformuläret blir ett enkelt första steg in i gruppen.

## Uppdragsansats och samhällsnytta

Vårt projekt kopplas till FN:s globala mål 3 – God hälsa och välbefinnande och mål 10 – Minskad ojämlikhet (The Global Goals, 2025). Dessa mål berör bland annat psykisk hälsa och inkludering, vilket ligger nära projektets syfte att skapa en gemenskap genom spel. På EU-nivå finns liknande ambitioner inom EU:s ungdomsstrategi 2019–2034 och arbete med psykisk hälsa (EUR-lex, 2023). Sveriges regering har en liknande strategi som heter Det handlar om livet 2025–2034 som fokuserar på psykisk hälsa och ett inkluderande samhälle (Folkhälsomyndigheten, 2026). Även Socialstyrelsen och MUCF arbetar med liknande frågor (Socialstyrelsen, 2020 & MUCF, n.d.) Genom att erbjuda en digital mötesplats via vårt projekt bidrar det till ökad gemenskap, delaktighet och social kontakt.

## Starta projektet

Webbsidan hostat lokalt på dator i sin standard webbläsare.

## Struktur

Mappöversikt och hur HTML, CSS, JavaScript och PHP hålls isär.

## Tolkningar och designval WIP

Drag 1: HTML- applikationsskal
Grunden för hela webbplatsen(struktur, navigation, behållare för JS)
Länkar i CSS och JS
Tillgängliggör lämpliga kontainrar för ECMA(JS)
Rotcontaintrar som JS kan använda
Tillgänglig struktur
Uppfyll samma krav som från HTML inlämningsuppgiften

Drag 2: CSS – responsiv design
Gemensam design(CSS grid & flexbox, media queries, responsive typografi och layout, interaktiva tillstånd som hover och fokus)
Konfigurera presentation av DOM
Responsivitet på olika enheter
Uppfyll samma krav som från CSS inlämningsuppgiften
JS bestämmer vilket innehåll som ska visas och uppdaterar webbpatsens HTML

Drag 3: ECMA – Vy och deklarativ rendering
Visa innehåll baserat på applikationens aktuella tillstånd
Filtreringsfunktion där JS uppdaterar visade minigames baserat på valt filter
Beskrivning av hur vyn ska se ut utifrån den data som skickas in
Demonstrerar: funktioner för rendering, dynamiskt HTML-innehåll, separering mellan data och presentation, rendering i rotcontainrar
Bearbetar och sparar information i händelser
Mål: intern modell av tillståndet, lokalt i klientens motor

Drag 4: ECMA – Tillstånd som definerar vyn
Applikationen har ett internt tillstånd i klientens JavaScript minne
Variabler i minnet styr hur vyn renderas

Drag 5: ECMA – Modell: Händelser som kommunikationskanal
Applikationens delar pratar med varandra via händelser
Bestämmer vad som ska flyttas, hur det ska flyttas, vem som lyssnar och vart det ska flyttas
Händelserna ska hanteras i modellen:
Inkomande från frontend/backend
Frontend
Vid behov i backend
Om möjligt använda event bubbling och event delegation
Förklara i markdown förklara hur händelserna är designade och implementerade

Drag 6: ECMA – kontroller och responsiv reaktivitet
Kopplar samman modellen, vyn och backend
Fetch() med POST för att hämta minigamesdata från PHP
Ser till att webbplatsen reagerar på användares handlingar så att frontend och backend fungerar tillsammans

## Referenser WIP

Numrerade länkar (URI/DOI) i en vedertagen standard.
Ska fixa numrerade länkar med referenser

## Credits

Ella: Ansvarar för drag 1 oh 6
Miranda: Ansvarar för drag 2 och 3
Emma: Ansvarar för drag 4 och 5
