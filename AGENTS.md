# AGENTS.md · Pieter Jan Uytterhoeven · portfolio

Hoe er aan deze site gewerkt wordt, door mij of door een AI-tool. Wat er op de site komt en waarom, staat in `content.md`.
Doet een AI iets wat ik niet wil, dan schrijf ik er een regel bij in de juiste sectie.

---

## Project

Mijn portfolio in Laravel. De lezers zijn recruiters van software- en webbedrijven. De belangrijkste actie: een project bekijken en daarna contact opnemen.

Dit bestand en `content.md` staan in `C:\Academiejaar2026-2027\UI UX`. De site zelf staat in de map `Portfolio_Site2` daarin. Alle paden hieronder vertrekken vanuit `UI UX`.

**Waar staat wat**

| Wat | Bestand |
| --- | ------- |
| Alle teksten, per taal | `Portfolio_Site2/lang/nl/site.php`, `Portfolio_Site2/lang/en/site.php` |
| Projecten (volgorde, beeld, links), mijn gegevens, vaardigheden | `Portfolio_Site2/config/portfolio.php` |
| Pagina's | `Portfolio_Site2/resources/views/`: `home.blade.php`, `project.blade.php`, `errors/404.blade.php`, met `layout.blade.php` rond elke pagina |
| De rots met routes | `Portfolio_Site2/resources/views/partials/topo.blade.php` |
| Tokens | `Portfolio_Site2/public/css/tokens.css` |
| Componenten en layout | `Portfolio_Site2/public/css/site.css` |
| Beelden en lettertype | `Portfolio_Site2/public/img/`, `Portfolio_Site2/public/fonts/` |
| Statische export voor Netlify | `php artisan portfolio:export` in `Portfolio_Site2/routes/console.php`, met de instellingen in `netlify.toml` |

---

## Inhoud

- Alle inhoud komt uit `content.md` en de vertaalbestanden. Verzin geen teksten, cijfers, projecten, logo's of beelden.
- Ontbreekt er iets, laat het onderdeel dan weg en zet het in `content.md` onder "Wat nog ontbreekt". Geen placeholders, geen lorem ipsum en geen lege stap op een projectpagina.
- Teamgenoten en contactpersonen van klanten noem ik niet bij naam, ook niet in screenshots. Schrijf "mijn team" of "een teamgenoot".
- Een screenshot toont geen namen, e-mailadressen, account-ID's of testgegevens. Knip ze weg of vervaag ze voor het beeld in `Portfolio_Site2/public/img/` komt.
- Een beeld of tekst die ik niet zelf maakte, komt in `content.md` onder Bronnen.
- Geen cv, thuisadres of telefoonnummer op de site. Contact bevat enkel e-mail, LinkedIn en GitHub.
- Wat over stage zoeken in mijn vorige portfolio stond, is niet meer relevant. Neem het niet over.

---

## Schrijfstijl

**Stem:** direct, niet kortaf. Beleefd, niet stijf. Eerlijk, niet bescheiden.

- Ik schrijf in de ik-vorm en spreek de lezer aan met "u".
- Korte zinnen: één idee per zin, geen bijzin in een bijzin.
- Concrete voorbeelden uit mijn eigen werk, geen algemene beweringen.
- Ik zeg eerlijk wat ik alleen op school leerde of nog niet kan.
- Knopteksten en linkteksten beginnen met een werkwoord: "Bekijk mijn projecten", "Ga naar de homepagina", "Probeer opnieuw".
- Een foutmelding zegt wat er misging en wat de bezoeker nu kan doen.
- Geen opener boven mijn naam: geen "Hoi, ik ben", geen "Welkom op mijn portfolio".
- Geen em dashes (—). Gebruik een punt, komma of dubbelpunt. Een en dash (–) mag alleen tussen datums: 2024–2027.
- Geen marketingwoorden: innovatief, naadloos, passie, oplossingen, next-level, cutting-edge.
- Hoogstens één klimverwijzing in de tekst per pagina. Navigatie en knoppen heten gewoon "Projecten", "Over mij" en "Contact".
- Labels beginnen met een hoofdletter: "Basis netwerken", niet "basis netwerken".

**Schrijf zoals deze zinnen**

- "Het werkt goed genoeg voor een proof of concept, maar niet voor een publieke applicatie."
- "Na mijn stage wil ik software developer worden binnen .NET en C#."
- "Java heb ik alleen op school geleerd."

**Zeg dit, niet dat**

- "ik bouwde", niet "ik creëerde"
- "ik studeer Toegepaste Informatica", niet "ik heb een sterke passie voor programmeren"
- "Java ken ik van school", niet "ervaren in Java"
- "ik klim en boulder", niet "klimmen is mijn grote passie"

---

## Taal

- Nederlands staat op `/`, Engels op `/en/`. Beide versies hebben dezelfde structuur.
- Een tekst staat nooit in een template. Elke tekst krijgt een sleutel in `Portfolio_Site2/lang/nl/site.php` én in `Portfolio_Site2/lang/en/site.php`.
- Komt er een Nederlandse tekst bij, schrijf dan ook de Engelse versie in dezelfde stijl en meld het, zodat ik ze kan nalezen.
- De taalknop heeft een vaste volgorde: NL links, EN rechts. Alleen de markering verschuift. De knop brengt je naar dezelfde pagina in de andere taal.
- `<html lang>` volgt de taal van de pagina, ook op de 404.
- Test elke layout met de langste van de twee teksten.

---

## Ontwerp

Het thema is boulderen. Het zit in de vormgeving, niet in de teksten.

- **Rots:** de intro is één scherm hoog, met rechts een rots. Elk project is een route op de rots, met dezelfde kleur en hetzelfde nummer als zijn routekaartje.
- **Routes:** een route is een link. Op de homepagina zijn alle routes in kleur. Op een projectpagina is alleen de route van dat project in kleur, en vervagen de andere. Het nummer van een vervaagde route blijft leesbaar.
- **Knop:** de knop is een stuk starttape, geel met gekartelde uiteinden. Geen ovale knoppen. Eén starttape per scherm.
- **Beweging:** bij het laden worden alleen de touwen getrokken. Er beweegt verder niets vanzelf: geen klimmertje, geen figuurtjes en geen `position: sticky`.
- **Lijsten:** vaardigheden en technologie staan als losse labels, nooit als komma-lijst.
- **Touwen:** Opleiding en Ervaring hangen aan een touw met bouten, in een eigen routekleur. De stappen van een project hangen aan een touw in de projectkleur.
- **Mijn rol:** staat in groepen (kaartjes) met korte punten. Een kaartje krijgt zijn eigen hoogte.
- **Geen lege vlakken:** kolommen naast elkaar zijn ongeveer even lang. Een staande gsm-screenshot staat op een breed scherm rechts naast de tekst.
- **Screenshots:** ze staan groot, onder de rots en vóór de stappen. Een klik opent de screenshot op volle grootte boven op de pagina, met een knop terug. De bezoeker verlaat de pagina nooit.
- **Volgorde:** de projecten staan in de volgorde van `Portfolio_Site2/config/portfolio.php`. Kleur en nummer horen bij de plaats, niet bij het project.

---

## Toegankelijk en responsive

Elke regel is te controleren. Ze komen uit de vorige lessen en de design principles van de Apple Human Interface Guidelines.

- **Smalste scherm:** elke pagina werkt vanaf 320 px, zonder zijwaarts scrollen.
- **Kolommen:** grid-kolommen zijn `minmax(0, 1fr)`, nooit kale `1fr`.
- **Zoom:** elke pagina werkt op 200 % zoom. Getest op 720 × 450 en 640 × 360: niets valt weg en niets breekt raar af.
- **Mijn naam:** wordt nooit afgebroken. Andere lange woorden mogen afbreken.
- **Contrast:** minstens 4,5 : 1 voor tekst, ook in hover- en uitgedoofde toestanden.
- **Klikzones:** minstens 44 px (`--size-target`).
- **Toetsenbord:** alles werkt met enkel het toetsenbord, met een zichtbare focus. Gebruik een `<a>` voor navigatie en een `<button>` voor een actie, nooit een klikbare `<div>`.
- **Beweging:** `prefers-reduced-motion` zet alle animaties uit.
- **Weg terug:** elke pagina heeft een weg terug: "Terug naar overzicht" op een projectpagina, "Ga naar de homepagina" op de 404, en "Terug naar de pagina" in de screenshotweergave.

---

## Design system

De waarden staan in de code, niet hier.

**Tokens**

- Alle tokens staan in `Portfolio_Site2/public/css/tokens.css`. Dat is de enige plek met kleurcodes, px en rem.
- `site.css`, de templates en inline `style`-attributen gebruiken alleen `var(--...)`. De enige uitzondering zijn breedtes in `@media`-regels: CSS laat daar geen variabelen toe. De breekpunten staan als commentaar onderaan `tokens.css`.
- Namen zeggen waarvoor een token dient, niet hoe het eruitziet: `--color-action`, niet `--yellow`.
- Groepen: `--color-*`, `--color-route-1` tot `-6`, `--font-*`, `--line-height-*`, `--tracking-*`, `--space-*`, `--size-*`, `--border-*`, `--radius-*`, `--shadow-offset-*`, `--duration-*`, en voor de rots `--stroke-*` en `--opacity-*`.
- Kies een bestaande stap uit de schaal. Past er echt geen, voeg dan eerst een token toe in `tokens.css`.

**Projectkleur**

- Een component in de kleur van een project leest `--route`. Zet die één keer op de omvattende tag: `style="--route: var(--color-route-N)"`. Het touw bij Over mij leest `--rope`.

**Componenten** (in `site.css`, elk met een kop in commentaar)

| Component | Klasse | Wanneer | Statussen |
| --- | --- | --- | --- |
| Starttape-knop | `.button` | De ene hoofdactie van een scherm | hover, ingedrukt, focus, uitgeschakeld |
| Knop op donker | `.button-ghost` | Acties in de screenshotweergave | hover, ingedrukt, focus, uitgeschakeld |
| Link terug | `.back` | Terug naar overzicht of homepagina | hover, focus |
| Routekaartje | `.tag` | Een project in het overzicht | hover, focus, ingedrukt |
| Volgende route | `.next-route` | Onderaan een projectpagina | hover, focus, ingedrukt |
| Route op de rots | `.route` | Link naar een project | hover, focus, vervaagd, `.is-focus` |
| Label | `.chips li`, `.tech li` | Een vaardigheid of technologie | geen, het is geen knop |
| Touw met bouten | `.rope`, `.beta` | Tijdlijn of stappen van een project | geen |
| Screenshot | `.shot-link`, `.shot` | Het beeld van een project | hover, focus, fout (`.is-broken`) |
| Screenshotweergave | `.lightbox` | Screenshot op volle grootte | laden, geladen, fout (`data-state`) |
| Taalknop | `.lang` | In de header | actief, hover, ingedrukt, focus |

---

## Een nieuw component bouwen

1. Kijk eerst of een component uit de tabel hierboven volstaat. Een tweede soort knop of kaart maak je alleen als het echt iets anders doet.
2. Gebruik alleen tokens. Heb je een nieuwe waarde nodig, voeg dan eerst een token toe in `tokens.css`, met een naam die zegt waarvoor hij dient.
3. Geef de klasse een naam die zegt wat het is (`.next-route`), en zet een kop in commentaar boven het component in `site.css`.
4. Bouw de statussen die erbij horen:
   - altijd hover en focus
   - uitgeschakeld als het niet altijd klikbaar is
   - laden en fout als het iets laadt, met een foutmelding en een weg terug
5. Alle tekst komt uit beide vertaalbestanden.
6. Hoort het bij een project, lees dan de kleur uit `--route`.
7. Zet het component in de tabel hierboven en controleer het met de lijst hieronder.

---

## Controle na elke wijziging

Een wijziging is pas klaar als de site nog aan deze regels voldoet.

| Regel | Zo controleer je het |
| ----- | -------------------- |
| Geen losse waarden | Zoek in `Portfolio_Site2/public/css/site.css` naar `#`, `px` en `rem`. Je mag alleen treffers vinden in `@media`-regels. |
| Niets scrollt zijwaarts | Bekijk elke pagina op 320, 390 en 1440 px breed, en op 200 % zoom. |
| Alles werkt met het toetsenbord | Loop elke pagina af met Tab. De focus is altijd zichtbaar, Enter opent een link, Escape sluit de screenshotweergave. |
| Contrast minstens 4,5 : 1 | Meet elk nieuw kleurpaar, ook in hover en in vervaagde toestand. |
| Twee talen | Bekijk elke pagina in het Nederlands en het Engels. Beide vertaalbestanden hebben dezelfde sleutels. |
| Teksten volgens de regels | Geen em dashes, placeholders of namen van teamgenoten, ook niet in `alt`-teksten. |

**Laatste controle:** 10 december 2026. Alle 16 pagina's (NL en EN: home, 6 projecten, 404) voldoen aan elke regel hierboven. Een automatische test met axe (WCAG 2.2 AA) vond geen fouten.
