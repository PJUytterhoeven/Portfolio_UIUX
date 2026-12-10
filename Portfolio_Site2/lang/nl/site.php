<?php

return array (
  'meta' => 
  array (
    'title' => 'Pieter Jan Uytterhoeven, portfolio',
    'description' => 'Portfolio van Pieter Jan Uytterhoeven, student Toegepaste Informatica aan Thomas More.',
  ),
  'nav' => 
  array (
    'skip' => 'Ga naar de inhoud',
    'projects' => 'Projecten',
    'about' => 'Over mij',
    'contact' => 'Contact',
    'switch_label' => 'Taal',
  ),
  'intro' => 
  array (
    'subtitle_1' => 'Student Toegepaste Informatica',
    'subtitle_2' => 'Applicatieontwikkeling',
    'text' => 'Ik studeer Toegepaste Informatica aan Thomas More en bouw vooral in C# en .NET. Van maart tot mei 2027 loop ik stage bij Remmicom. Daarna wil ik als .NET-developer aan de slag.',
    'cta' => 'Bekijk mijn projecten',
  ),
  'projects' => 
  array (
    'title' => 'Projecten',
    'open' => 'Bekijk project',
    'items' => 
    array (
      'grafiekje' => 
      array (
        'name' => '\'t Grafiekje',
        'summary' => 'Communicatie-app voor een basisschool',
        'context' => 'Echte klant',
      ),
      'foodlens' => 
      array (
        'name' => 'FoodLens',
        'summary' => 'Maaltijden herkennen op een foto',
        'context' => 'Schoolproject',
      ),
      'ku-loket' => 
      array (
        'name' => 'KU Loket-redesign',
        'summary' => 'Studentenportaal herontworpen',
        'context' => 'Schoolproject',
      ),
      'kvv-rauw' => 
      array (
        'name' => 'KVV Rauw',
        'summary' => 'Clubplatform voor een voetbalclub',
        'context' => 'Live website',
      ),
      'captain-alex' => 
      array (
        'name' => 'Captain Alex',
        'summary' => 'Landbouwadvies per sms voor boeren in Tanzania',
        'context' => 'Projectweek',
      ),
      'vepymo' => 
      array (
        'name' => 'Vepymo',
        'summary' => 'Het Order-to-Cash-proces van een bedrijf digitaliseren',
        'context' => 'Echte klant, in ontwikkeling',
      ),
    ),
    'route' => 'Route',
  ),
  'project' => 
  array (
    'what' => 'Wat',
    'for_whom' => 'Voor wie',
    'role' => 'Mijn rol',
    'tech' => 'Technologie',
    'problem' => 'Probleem',
    'approach' => 'Aanpak',
    'result' => 'Resultaat',
    'links' => 'Links',
    'next' => 'Volgend project',
    'back' => 'Terug naar overzicht',
    'items' => 
    array (
      'grafiekje' => 
      array (
        'tech' => 
        array (
          0 => 'Angular 22',
          1 => 'Tailwind 4',
          2 => '.NET 10',
          3 => 'ASP.NET Core Web API',
          4 => 'EF Core 10',
          5 => 'PostgreSQL 16',
          6 => 'Auth0',
          7 => 'Cloudflare Pages',
          8 => 'Render',
          9 => 'Docker',
          10 => 'Neon',
          11 => 'SkiaSharp',
          12 => 'ffmpeg',
          13 => 'k6',
        ),
        'what' => 'Communicatie-app tussen leerkrachten en ouders voor Basisschool \'t Grafiekje in Tongerlo. De app vervangt ParentCom.',
        'for_whom' => 'Echte klant. Schoolproject voor het vak Software Engineering, in een team van 4, met sprints.',
        'role_intro' => 'Ik zette Jira op, hielp met de CI/CD en bouwde deze features:',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'Media',
            'items' => 
            array (
              0 => 'MKV-video\'s ondersteunen',
              1 => 'Foto\'s en video\'s automatisch kleiner maken in de backend (SkiaSharp voor foto\'s, ffmpeg voor video\'s)',
              2 => 'Max. 30 foto\'s of video\'s per aankondiging',
              3 => 'Foto\'s per pagina tonen en er meerdere tegelijk verwijderen',
            ),
          ),
          1 => 
          array (
            'title' => 'Kalender',
            'items' => 
            array (
              0 => 'Kalender met activiteiten op de homepagina',
              1 => 'Oudercontacten in de kalender',
            ),
          ),
          2 => 
          array (
            'title' => 'Oudercontact beheren',
            'items' => 
            array (
              0 => 'Datums in het verleden tegenhouden',
              1 => 'Meerdere tijdsloten tegelijk verwijderen',
            ),
          ),
          3 => 
          array (
            'title' => 'Performance',
            'items' => 
            array (
              0 => 'Paginering, thumbnails, caching, limieten, cache-headers',
              1 => 'Getest met k6',
            ),
          ),
          4 => 
          array (
            'title' => 'Klassen',
            'items' => 
            array (
              0 => 'Leerkracht toewijzen op de klassenpagina',
            ),
          ),
          5 => 
          array (
            'title' => 'UI',
            'items' => 
            array (
              0 => 'Succesmeldingen als popup',
              1 => 'Popup in het midden op gsm',
              2 => 'Herhaling verborgen voor ouders',
              3 => 'Voorbeeld "Groen" bij een nieuwe klas',
            ),
          ),
        ),
        'problem' => 'Auth0 en merge conflicts in het team. We losten het op door uit te proberen.',
        'approach' => '',
        'result' => 'Nog in ontwikkeling. Tussentijdse demo bij de klant in november 2026 verliep goed.',
        'links' => '',
        'gallery' => 
        array (
        ),
      ),
      'foodlens' => 
      array (
        'tech' => 
        array (
          0 => '.NET MAUI',
          1 => 'XAML',
          2 => 'MVVM',
          3 => 'Azure Computer Vision',
          4 => 'Azure OpenAI',
          5 => 'USDA',
          6 => 'ZXing',
          7 => 'Open Food Facts',
          8 => 'LocalDB',
          9 => 'ngrok',
        ),
        'what' => '.NET MAUI-app die een maaltijd herkent op een foto en ze bijhoudt in een voedingsdagboek, met geschatte voedingswaarden.',
        'for_whom' => 'Schoolopdracht AI.NET, Challenge 1. Team van 2.',
        'role_intro' => '',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'App',
            'items' => 
            array (
              0 => 'Repo en .NET MAUI-solution opgezet',
              1 => '6 schermen ontworpen in XAML',
              2 => 'Volledige MVVM-laag gebouwd',
            ),
          ),
          1 => 
          array (
            'title' => 'Voeding',
            'items' => 
            array (
              0 => 'Voedingswaarden via USDA, met Azure OpenAI als terugval',
              1 => 'Grammen per ingrediënt aanpasbaar',
              2 => 'Barcodes scannen',
            ),
          ),
          2 => 
          array (
            'title' => 'Maaltijden',
            'items' => 
            array (
              0 => 'Ontbijt, lunch, avondeten en snacks',
              1 => 'Maaltijden en vorige dagen bewerken',
            ),
          ),
          3 => 
          array (
            'title' => 'API',
            'items' => 
            array (
              0 => 'App gekoppeld aan de API',
              1 => 'Velden EatenAt en Grams toegevoegd',
            ),
          ),
        ),
        'problem' => 'Een realistische schatting maken. De herkenning verwarde vaak producten die op elkaar lijken, zoals yoghurt en melk. Daarom kan je de grammen per ingrediënt aanpassen en kan je ook een barcode scannen.',
        'approach' => '',
        'result' => 'Werkt goed genoeg als proof of concept, nog niet voor een publieke app.',
        'links' => 'De code staat in een privé-repository.',
        'gallery' => 
        array (
        ),
      ),
      'ku-loket' => 
      array (
        'tech' => 
        array (
          0 => 'Figma',
          1 => 'Heuristische evaluatie (Nielsen)',
          2 => 'Lo-fi',
          3 => 'Hi-fi',
          4 => 'Design system',
        ),
        'what' => 'Herontwerp van de startpagina van het studentenportaal KU Loket.',
        'for_whom' => 'Groepsopdracht voor het vak UI/UX.',
        'role_intro' => 'Ik ontwierp mee aan het hele proces: van gebruikersanalyse over lo-fi tot hi-fi.',
        'role_groups' => 
        array (
        ),
        'problem' => 'De menutitels zeiden niet wat eronder valt.',
        'approach' => 'Dropdowns met concrete, correcte informatie over wat elk menu bevat.',
        'result' => 'Hi-fi-schermen en een design system in Figma.',
        'links' => '',
        'gallery' => 
        array (
          0 => 'Startpagina',
          1 => 'Examenresultaten',
          2 => 'Herinschrijving: opleiding kiezen',
        ),
      ),
      'captain-alex' => 
      array (
        'tech' => 
        array (
          0 => 'IoT-sensoren op zonne-energie',
          1 => 'Sms',
          2 => 'AI',
        ),
        'what' => 'Concept voor boeren in afgelegen streken in Tanzania die alleen een eenvoudige gsm hebben. Sensoren op zonne-energie meten bodem, vocht, pH en gewas. De data gaat via sms naar een AI-systeem, en de boer krijgt advies terug per sms. Werkt zonder internet.',
        'for_whom' => 'More Professional Week aan Thomas More. Team van 5.',
        'role_intro' => 'Ik werkte aan de development-kant van het concept.',
        'role_groups' => 
        array (
        ),
        'problem' => '',
        'approach' => '',
        'result' => 'Een concept, uitgewerkt in één projectweek.',
        'links' => '',
        'gallery' => 
        array (
        ),
      ),
      'kvv-rauw' => 
      array (
        'tech' => 
        array (
          0 => 'PHP',
          1 => 'Laravel',
          2 => 'MySQL',
          3 => 'Rolgebaseerde toegang',
        ),
        'what' => 'Een Laravel-platform dat alles van voetbalclub KVV Rauw op één plek zet.',
        'for_whom' => 'Spelers, trainers en beheerders van voetbalclub KVV Rauw.',
        'role_intro' => 'Ik bouwde het platform, met aparte toegang per rol:',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'Spelers',
            'items' => 
            array (
              0 => 'Afwezigheden doorgeven',
              1 => 'Betalingen',
              2 => 'Carpoolen',
            ),
          ),
          1 => 
          array (
            'title' => 'Trainers',
            'items' => 
            array (
              0 => 'Wedstrijden en trainingen beheren',
              1 => 'Aanwezigheidslijsten',
            ),
          ),
          2 => 
          array (
            'title' => 'Beheerders',
            'items' => 
            array (
              0 => 'Gebruikers beheren',
              1 => 'Materiaal beheren',
            ),
          ),
        ),
        'problem' => '',
        'approach' => '',
        'result' => 'Het platform staat online.',
        'links' => '',
        'gallery' => 
        array (
        ),
      ),
      'vepymo' => 
      array (
        'tech' => 
        array (
          0 => 'Order-to-Cash',
          1 => 'Procesanalyse',
          2 => 'Projectplan',
          3 => 'Scrum',
        ),
        'what' => 'Vepymo wil zijn Order-to-Cash-proces digitaliseren, van bestelling tot betaling. Ons team werkt daar een oplossing voor uit.',
        'for_whom' => 'Echte klant. Schoolproject VEP aan Thomas More, in team en in sprints.',
        'role_intro' => 'Ik schreef mee aan het projectplan en bracht de planning in de presentatie.',
        'role_groups' => 
        array (
        ),
        'problem' => 'Vepymo heeft weinig tijd. We zien de klant hooguit één keer in sprint 0, en dan kort. Onze vragen moeten dus op voorhand klaar zijn.',
        'approach' => '',
        'result' => 'Nog in ontwikkeling. Het projectplan staat, het bouwen volgt.',
        'links' => '',
        'gallery' => 
        array (
        ),
      ),
    ),
    'link_labels' => 
    array (
      'site' => 'Bekijk de website',
      'github' => 'Bekijk de code op GitHub',
      'post' => 'Bekijk de post op LinkedIn',
      'figma' => 'Bekijk het ontwerp in Figma',
    ),
    'image_alt' => 'Screenshot van ',
    'image_error' => 'Deze screenshot kon niet laden.',
    'zoom_loading' => 'Screenshot laden',
    'zoom_error_title' => 'Deze screenshot kon niet laden.',
    'zoom_error_text' => 'Probeer het opnieuw. Lukt het niet, ga dan terug naar de pagina: daar staat alle uitleg ook.',
    'zoom_retry' => 'Probeer opnieuw',
    'zoom_close' => 'Terug naar de pagina',
    'zoom_label' => 'Screenshot op volle grootte',
    'gallery_title' => 'Schermen',
  ),
  'about' => 
  array (
    'title' => 'Over mij',
    'text' => 'Ik woon in Mol en studeer Toegepaste Informatica, Applicatieontwikkeling, aan Thomas More. Naast school klim ik: hoog aan het touw en boulderen. Ik speel graag strategiespellen en bouw kleine applicaties voor mezelf.',
    'experience_title' => 'Ervaring',
    'experience' => 
    array (
      0 => 
      array (
        'role' => 'Stage',
        'org' => 'Remmicom',
        'place' => 'Westmeerbeek',
        'period' => 'maart–mei 2027',
        'text' => '.NET/Angular',
      ),
      1 => 
      array (
        'role' => 'Verkoopmedewerker',
        'org' => 'Gamma',
        'place' => 'Mol, eerder Balen',
        'period' => 'sinds juli 2025',
        'text' => 'Kassa, klanten helpen met aankopen en productvragen, schappen bijvullen.',
      ),
      2 => 
      array (
        'role' => 'IT-support',
        'org' => 'Dynamic Software',
        'place' => 'Ranst',
        'period' => 'juli–september 2025',
        'text' => 'Ik installeerde en updatete software bij klanten, volledig op afstand. Ik analyseerde logs en valideerde data in SQL-databases, en schreef queries voor dataconversies. In een intern C#-programma voerde ik klantspecifieke aanpassingen door.',
      ),
      3 => 
      array (
        'role' => 'Assistent-slager',
        'org' => 'Carrefour',
        'place' => 'Mol',
        'period' => 'juli 2024 – februari 2025',
        'text' => '',
      ),
      4 => 
      array (
        'role' => 'Vakkenvuller',
        'org' => 'Carrefour',
        'place' => 'Mol',
        'period' => 'juli 2023',
        'text' => '',
      ),
      5 => 
      array (
        'role' => 'Fabrieksmedewerker',
        'org' => 'Vanhees Metalen',
        'place' => 'Lommel',
        'period' => '2022',
        'text' => '',
      ),
    ),
    'education_title' => 'Opleiding',
    'education' => 
    array (
      0 => 
      array (
        'title' => 'Bachelor Toegepaste Informatica, Applicatieontwikkeling',
        'org' => 'Thomas More',
        'period' => '2024–2027',
      ),
      1 => 
      array (
        'title' => 'Toegepaste Informatica',
        'org' => 'Sint-Jan Berghmanscollege',
        'period' => '2022–2024',
      ),
    ),
    'skills_title' => 'Vaardigheden',
    'skills_other' => 'Extra kennis',
    'skills_other_list' => 'Qlik Sense, BPMN-modellering, Basis netwerken, Jira, Scrum',
    'languages_title' => 'Talen',
    'languages' => 'Nederlands (moedertaal), Engels (vlot), Frans (basis)',
    'photo_alt' => 'Foto van Pieter Jan Uytterhoeven',
    'skill_groups' => 
    array (
      'software' => 'Software',
      'web' => 'Web',
      'mobile' => 'Mobiel en AR',
      'data' => 'Data en tools',
    ),
  ),
  'contact' => 
  array (
    'title' => 'Contact',
    'email' => 'E-mail',
    'linkedin' => 'LinkedIn',
    'github' => 'GitHub',
  ),
  'footer' => 
  array (
    'tagline' => 'Student Toegepaste Informatica',
    'contact' => 'Contact',
    'top' => 'Naar boven',
  ),
  'not_found' => 
  array (
    'title' => 'Pagina niet gevonden',
    'heading' => 'Deze pagina bestaat niet.',
    'text' => 'De link klopt niet of de pagina is verhuisd.',
    'home' => 'Ga naar de homepagina',
  ),
);
