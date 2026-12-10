# content.md · Pieter Jan Uytterhoeven · portfolio

Het inhoudsplan van mijn portfolio: wat erop komt, voor wie, in welke volgorde en waarom.
De teksten zelf staan in de site: `Portfolio_Site2/lang/nl/site.php` en `Portfolio_Site2/lang/en/site.php`. De projectgegevens staan in `Portfolio_Site2/config/portfolio.php`.
Hoe er aan de site gewerkt wordt, staat in `AGENTS.md`.

---

## Brief

- **Wat:** Mijn eigen portfolio, als website in het Nederlands (standaard) en het Engels.
- **Voor wie:** Recruiters van software- en webontwikkelingsbedrijven. Ze hebben weinig tijd en willen snel zien wat ik echt gebouwd heb.
- **Wat moet die bezoeker kunnen doen:** In een paar seconden weten wie ik ben en wat ik zoek. Met projecten als bewijs zien wat ik kan. Daarna contact met mij opnemen.
- **Wat ik zoek:** Na mijn stage bij Remmicom (maart–mei 2027) wil ik aan de slag als .NET/C#-developer. Webontwikkeling met PHP/Laravel, Angular of React interesseert me ook.
- **Persoonlijke toets:** Ik klim en boulder. Dat zit in de vormgeving (een klimmuur met een route per project), niet in woordgrappen.
- **Waar ik ernaar verwijs:** mijn cv, LinkedIn en sollicitaties.

---

## Sitemap en volgorde

```
/  (Nederlands)              /en/  (Engels, zelfde structuur)
├── 1. Intro         wie ik ben en wat ik zoek, met de rots: één route per project
├── 2. Projecten     6 routekaartjes
├── 3. Over mij      tekst en foto, opleiding, ervaring, vaardigheden, talen
└── 4. Contact       e-mail, LinkedIn, GitHub

/projecten/[naam]            /en/projects/[naam]
├── Project en zijn route op de rots
├── Screenshot
├── Wat · Voor wie · Mijn rol · Probleem en aanpak · Resultaat · Links
└── Volgend project, terug naar overzicht

Elke andere URL              404 met een weg terug
Op elke pagina               header (naam, menu, taalknop NL | EN) en footer
```

**Waarom deze volgorde**

- **Intro eerst:** een recruiter beslist in een paar seconden of hij verder leest. Daarom staan wie ik ben en wat ik zoek bovenaan, in één scherm.
- **Projecten meteen erna:** dat is het bewijs en de reden van het bezoek. De rots in de intro toont ze al: elke route is een link naar een project, en de knop scrolt ernaartoe.
- **Over mij na de projecten:** wie de projecten interessant vindt, wil daarna weten wie erachter zit.
- **Contact als laatste:** het logische einde, na het bewijs en de persoon. Het staat ook in het menu en in de footer, dus de bezoeker hoeft niet te scrollen.
- **Volgorde van de projecten:** eerst projecten voor echte klanten (Vepymo, 't Grafiekje, KVV Rauw), daarna schoolprojecten (FoodLens, Captain Alex), als laatste een ontwerp zonder code (KU Loket). Het nummer en de kleur van een project horen bij die plaats.
- **Volgorde op een projectpagina:** de screenshot staat bovenaan, omdat een bezoeker eerst kijkt en dan pas leest. Daarna gaat de pagina van algemeen naar specifiek: wat, voor wie, mijn rol, wat moeilijk was, het resultaat. Onderaan staat het volgende project, zodat de bezoeker niet terug hoeft.

---

## Secties

### 1. Intro · `/`

- **Doel:** In een paar seconden duidelijk maken wie ik ben, wat ik doe en wat ik zoek.
- **Voor wie:** Een recruiter die de site voor het eerst opent.
- **Kernboodschap:** Student Toegepaste Informatica die vooral in C# en .NET bouwt, binnenkort op stage, daarna .NET-developer.
- **Inhoud:** mijn naam als titel (geen opener erboven), "Student Toegepaste Informatica, Applicatieontwikkeling", drie zinnen over studie, stage en wat ik zoek. Rechts de rots met een route per project.
- **Actie:** "Bekijk mijn projecten" → #projecten

### 2. Projecten · `/#projecten`

- **Doel:** Bewijzen wat ik kan, met echte projecten in plaats van een lijst vaardigheden.
- **Voor wie:** Een recruiter die wil zien wat ik echt gebouwd heb.
- **Kernboodschap:** Ik bouw echte software, ook voor echte klanten, in .NET, web en mobiel.
- **Inhoud:** zes routekaartjes, elk met nummer, kleur, naam, één zin, context en technologie. Geen introtekst.

| # | Project | Kernboodschap | Context | Beeld |
| - | ------- | ------------- | ------- | ----- |
| 1 | Vepymo | Het Order-to-Cash-proces van een bedrijf digitaliseren | Echte klant, in ontwikkeling | geen (nog niet gebouwd) |
| 2 | 't Grafiekje | Communicatie-app voor een basisschool, met mijn features in media, kalender en performance | Echte klant, in ontwikkeling | `grafiekje.png` |
| 3 | KVV Rauw | Clubplatform voor een voetbalclub, met toegang per rol | Live website | `kvv-rauw.png` |
| 4 | FoodLens | Maaltijden herkennen op een foto, in .NET MAUI met Azure | Schoolproject | `foodlens.jpg` (gsm) |
| 5 | Captain Alex | Landbouwadvies per sms voor boeren in Tanzania | Projectweek | `captain-alex.png` |
| 6 | KU Loket | Herontwerp van een studentenportaal, van analyse tot hi-fi | Schoolproject | `ku-loket-startpagina.png` |

- **Actie:** klik op een kaartje → projectpagina

### 3. Over mij · `/#over-mij`

- **Doel:** De persoon achter de projecten tonen.
- **Voor wie:** Een recruiter die na de projecten wil weten met wie hij te maken heeft.
- **Kernboodschap:** Een student uit Mol die naast school klimt, werkervaring heeft buiten de IT en eerlijk zegt wat hij kan.
- **Inhoud:**
  - Tekst en foto naast elkaar, even hoog. De tekst vermeldt het klimmen één keer.
  - Opleiding (2) en Ervaring (6), elk als touw met bouten, recentste eerst.
  - Vaardigheden als losse labels in groepen: Software, Web, Mobiel en AR, Data en tools, Extra kennis. Daarnaast Talen.
- **Actie:** geen knop. Contact staat er meteen onder.

### 4. Contact · `/#contact`

- **Doel:** De bezoeker neemt contact op, zonder te zoeken hoe.
- **Voor wie:** Een recruiter die mij wil spreken.
- **Kernboodschap:** Zo bereikt u mij.
- **Inhoud:** enkel e-mail, LinkedIn en GitHub. Geen tekst, geen formulier, geen cv.
- **Niet op de site:** cv, thuisadres, telefoonnummer, gegevens van referenties.

### 5. Projectpagina · `/projecten/[naam]`

- **Doel:** Eén project in detail tonen: wat ik deed, wat moeilijk was en wat het opleverde.
- **Voor wie:** Een recruiter die een project van dichtbij wil bekijken.
- **Kernboodschap:** Dit deed ik zelf, zo pakte ik het aan, en dit leverde het op.
- **Inhoud:** naam, één zin, context en technologie, met de rots waarop alleen deze route in kleur staat. Daaronder de screenshot en de stappen langs een touw: Wat, Voor wie, Mijn rol (in groepen), Probleem en aanpak, Resultaat, Links. Een stap zonder inhoud valt weg.
- **Interactie:** een klik op de screenshot opent hem op volle grootte boven op de pagina, met de statussen laden, geladen en fout. Bij een fout staan "Probeer opnieuw" en "Terug naar de pagina" erbij.
- **Actie:** "Volgend project". Daarnaast de kleinere link "Terug naar overzicht".

### 6. 404 · elke URL die niet bestaat

- **Doel:** Wie een verkeerde link volgt, raakt niet vast.
- **Voor wie:** Iedereen met een oude of foute link.
- **Kernboodschap:** Deze pagina bestaat niet, hier gaat u verder.
- **Inhoud:** "404", één zin uitleg. Onder `/en/` in het Engels.
- **Actie:** één knop: "Ga naar de homepagina".

### 7. Header en footer · op elke pagina

- **Doel:** Op elke pagina kunnen navigeren en contact opnemen.
- **Header:** mijn naam (link naar home), Projecten, Over mij, Contact, en de taalknop NL | EN. De taalknop brengt je naar dezelfde pagina in de andere taal.
- **Footer:** één compacte rij met naam, "Student Toegepaste Informatica", e-mail, LinkedIn en GitHub. Daaronder © 2026 en "Naar boven".

---

## Wat nog ontbreekt

Tot iets binnen is, laat de site het weg. Er staan geen placeholders op de site.

| Wat | Waar | Van wie |
| --- | ---- | ------- |
| Technologie, teamgrootte en mijn eigen bouwwerk bij Vepymo | Projectpagina Vepymo | van mezelf, zodra de bouw start na het projectplan |
| Screenshot van Vepymo | Projectpagina Vepymo | van mezelf, zodra er iets gebouwd is |
| Schermen Examenresultaten en Herinschrijving (`ku-loket-examenresultaten.png`, `ku-loket-herinschrijving.png`) | Projectpagina KU Loket | van mezelf, export uit ons Figma-bestand |
| Figma-link die iedereen kan openen, en een echte naam in plaats van "Untitled" | Projectpagina KU Loket | van mezelf of mijn teamgenoot (eigenaar van het bestand) |
| Wat ik concreet bouwde bij Captain Alex | Projectpagina Captain Alex | van mezelf |
| Voor en na van de performance bij 't Grafiekje (k6-resultaten) | Projectpagina 't Grafiekje | van mezelf (optioneel) |
| Bevestiging dat barcode scannen en grammen aanpassen een antwoord waren op de verwarring in de herkenning | Projectpagina FoodLens | van mezelf |
| Toestemming om screenshots van klantprojecten te tonen | 't Grafiekje, KVV Rauw | van de klanten |
| Klimfoto | Over mij | van mezelf (optioneel) |

---

## Bronnen

### Teksten

- Alle teksten zijn van mij. Een deel van de projectinfo komt uit mijn vorige portfolio (pjuytterhoeven.github.io).
- Eerste versies van teksten en de Engelse vertaling zijn opgesteld met AI (Claude), op basis van mijn eigen info en schrijfstijl. Daarna heb ik ze nagelezen en aangepast.

### Beelden

| Beeld | Bron |
| ----- | ---- |
| Foto van mij (`pieter-jan.jpg`) | foto van mij, door mezelf aangeleverd |
| De rots met routes | getekend in code (SVG) voor deze site, met hulp van AI (Claude) |
| Screenshot 't Grafiekje | eigen screenshot van de app van ons team. Naam en account van de testgebruiker zijn vervaagd. |
| Screenshot KVV Rauw | eigen screenshot van kvvrauwportaal.be. Het clublogo is van KVV Rauw. De footer met namen is weggeknipt. |
| Screenshot FoodLens | eigen screenshot van de app op mijn gsm |
| Screenshot Captain Alex | eigen screenshot van het teamproject uit de More Professional Week |
| KU Loket-startpagina | ons eigen ontwerp in Figma. Het logo en de naam KU Loket zijn van KU Leuven. |

### Lettertype

- Bricolage Grotesque van Mathieu Triay, via Google Fonts, onder de SIL Open Font License. Het staat lokaal in `Portfolio_Site2/public/fonts/`.
