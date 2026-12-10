<?php

return array (
  'meta' => 
  array (
    'title' => 'Pieter Jan Uytterhoeven, portfolio',
    'description' => 'Portfolio of Pieter Jan Uytterhoeven, Applied Computer Science student at Thomas More.',
  ),
  'nav' => 
  array (
    'skip' => 'Skip to content',
    'projects' => 'Projects',
    'about' => 'About me',
    'contact' => 'Contact',
    'switch_label' => 'Language',
  ),
  'intro' => 
  array (
    'subtitle_1' => 'Applied Computer Science student',
    'subtitle_2' => 'Application Development',
    'text' => 'I study Applied Computer Science at Thomas More and mostly build in C# and .NET. From March to May 2027 I do my internship at Remmicom. After that, I want to work as a .NET developer.',
    'cta' => 'See my projects',
  ),
  'projects' => 
  array (
    'title' => 'Projects',
    'open' => 'View project',
    'items' => 
    array (
      'grafiekje' => 
      array (
        'name' => '\'t Grafiekje',
        'summary' => 'Communication app for a primary school',
        'context' => 'Real client',
      ),
      'foodlens' => 
      array (
        'name' => 'FoodLens',
        'summary' => 'Recognising meals from a photo',
        'context' => 'School project',
      ),
      'ku-loket' => 
      array (
        'name' => 'KU Loket redesign',
        'summary' => 'Student portal redesigned',
        'context' => 'School project',
      ),
      'kvv-rauw' => 
      array (
        'name' => 'KVV Rauw',
        'summary' => 'Club platform for a football club',
        'context' => 'Live website',
      ),
      'captain-alex' => 
      array (
        'name' => 'Captain Alex',
        'summary' => 'Farming advice by text message for farmers in Tanzania',
        'context' => 'Project week',
      ),
      'vepymo' => 
      array (
        'name' => 'Vepymo',
        'summary' => 'Digitalising a company\'s Order-to-Cash process',
        'context' => 'Real client, in development',
      ),
    ),
    'route' => 'Route',
  ),
  'project' => 
  array (
    'what' => 'What',
    'for_whom' => 'For whom',
    'role' => 'My role',
    'tech' => 'Technology',
    'problem' => 'Problem',
    'approach' => 'Approach',
    'result' => 'Result',
    'links' => 'Links',
    'next' => 'Next project',
    'back' => 'Back to overview',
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
        'what' => 'Communication app between teachers and parents for Primary School \'t Grafiekje in Tongerlo. The app replaces ParentCom.',
        'for_whom' => 'Real client. School project for the Software Engineering course, in a team of 4, working in sprints.',
        'role_intro' => 'I set up Jira, helped with CI/CD and built these features:',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'Media',
            'items' => 
            array (
              0 => 'Support for MKV videos',
              1 => 'Automatically shrinking photos and videos in the backend (SkiaSharp for photos, ffmpeg for videos)',
              2 => 'Max. 30 photos or videos per announcement',
              3 => 'Showing photos per page and deleting several at once',
            ),
          ),
          1 => 
          array (
            'title' => 'Calendar',
            'items' => 
            array (
              0 => 'Calendar with activities on the home page',
              1 => 'Parent meetings in the calendar',
            ),
          ),
          2 => 
          array (
            'title' => 'Managing parent meetings',
            'items' => 
            array (
              0 => 'Blocking dates in the past',
              1 => 'Deleting several time slots at once',
            ),
          ),
          3 => 
          array (
            'title' => 'Performance',
            'items' => 
            array (
              0 => 'Pagination, thumbnails, caching, limits, cache headers',
              1 => 'Tested with k6',
            ),
          ),
          4 => 
          array (
            'title' => 'Classes',
            'items' => 
            array (
              0 => 'Assigning a teacher on the class page',
            ),
          ),
          5 => 
          array (
            'title' => 'UI',
            'items' => 
            array (
              0 => 'Success messages as a popup',
              1 => 'Popup centred on mobile',
              2 => 'Repetition hidden for parents',
              3 => 'Example "Green" for a new class',
            ),
          ),
        ),
        'problem' => 'Auth0 and merge conflicts in the team. We solved them by trial and error.',
        'approach' => '',
        'result' => 'Still in development. The intermediate demo for the client in November 2026 went well.',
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
        'what' => '.NET MAUI app that recognises a meal from a photo and keeps it in a food diary, with estimated nutritional values.',
        'for_whom' => 'School assignment AI.NET, Challenge 1. Team of 2.',
        'role_intro' => '',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'App',
            'items' => 
            array (
              0 => 'Set up the repo and .NET MAUI solution',
              1 => 'Designed 6 screens in XAML',
              2 => 'Built the full MVVM layer',
            ),
          ),
          1 => 
          array (
            'title' => 'Nutrition',
            'items' => 
            array (
              0 => 'Nutritional values from USDA, with Azure OpenAI as a fallback',
              1 => 'Adjustable grams per ingredient',
              2 => 'Barcode scanning',
            ),
          ),
          2 => 
          array (
            'title' => 'Meals',
            'items' => 
            array (
              0 => 'Breakfast, lunch, dinner and snacks',
              1 => 'Editing meals and previous days',
            ),
          ),
          3 => 
          array (
            'title' => 'API',
            'items' => 
            array (
              0 => 'Connected the app to the API',
              1 => 'Added the EatenAt and Grams fields',
            ),
          ),
        ),
        'problem' => 'Making a realistic estimate. The recognition often confused products that look alike, such as yoghurt and milk. That is why you can adjust the grams per ingredient and also scan a barcode.',
        'approach' => '',
        'result' => 'Works well enough as a proof of concept, not yet for a public app.',
        'links' => 'The code is in a private repository.',
        'gallery' => 
        array (
        ),
      ),
      'ku-loket' => 
      array (
        'tech' => 
        array (
          0 => 'Figma',
          1 => 'Heuristic evaluation (Nielsen)',
          2 => 'Lo-fi',
          3 => 'Hi-fi',
          4 => 'Design system',
        ),
        'what' => 'Redesign of the start page of the KU Loket student portal.',
        'for_whom' => 'Group assignment for the UI/UX course.',
        'role_intro' => 'I helped design the whole process: from user analysis to lo-fi and hi-fi.',
        'role_groups' => 
        array (
        ),
        'problem' => 'The menu titles did not say what was in each menu.',
        'approach' => 'Dropdowns with concrete, correct information about what each menu contains.',
        'result' => 'Hi-fi screens and a design system in Figma.',
        'links' => '',
        'gallery' => 
        array (
          0 => 'Start page',
          1 => 'Exam results',
          2 => 'Re-enrolment: choosing a programme',
        ),
      ),
      'captain-alex' => 
      array (
        'tech' => 
        array (
          0 => 'Solar-powered IoT sensors',
          1 => 'Text messages',
          2 => 'AI',
        ),
        'what' => 'Concept for farmers in remote areas of Tanzania who only have a basic mobile phone. Solar-powered sensors measure soil, moisture, pH and crops. The data goes by text message to an AI system, and the farmer gets advice back by text message. Works without internet.',
        'for_whom' => 'More Professional Week at Thomas More. Team of 5.',
        'role_intro' => 'I worked on the development side of the concept.',
        'role_groups' => 
        array (
        ),
        'problem' => '',
        'approach' => '',
        'result' => 'A concept, worked out in one project week.',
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
          3 => 'Role-based access',
        ),
        'what' => 'A Laravel platform that puts everything of football club KVV Rauw in one place.',
        'for_whom' => 'Players, trainers and admins of football club KVV Rauw.',
        'role_intro' => 'I built the platform, with separate access per role:',
        'role_groups' => 
        array (
          0 => 
          array (
            'title' => 'Players',
            'items' => 
            array (
              0 => 'Reporting absences',
              1 => 'Payments',
              2 => 'Carpooling',
            ),
          ),
          1 => 
          array (
            'title' => 'Trainers',
            'items' => 
            array (
              0 => 'Managing matches and training sessions',
              1 => 'Attendance lists',
            ),
          ),
          2 => 
          array (
            'title' => 'Admins',
            'items' => 
            array (
              0 => 'Managing users',
              1 => 'Managing equipment',
            ),
          ),
        ),
        'problem' => '',
        'approach' => '',
        'result' => 'The platform is online.',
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
          1 => 'Process analysis',
          2 => 'Project plan',
          3 => 'Scrum',
        ),
        'what' => 'Vepymo wants to digitalise its Order-to-Cash process, from order to payment. Our team is working out a solution for them.',
        'for_whom' => 'Real client. School project VEP at Thomas More, as a team and in sprints.',
        'role_intro' => 'I co-wrote the project plan and presented the planning.',
        'role_groups' => 
        array (
        ),
        'problem' => 'Vepymo has little time. We see the client at most once in sprint 0, and only briefly. So our questions have to be ready beforehand.',
        'approach' => '',
        'result' => 'Still in development. The project plan is done, the building comes next.',
        'links' => '',
        'gallery' => 
        array (
        ),
      ),
    ),
    'link_labels' => 
    array (
      'site' => 'Visit the website',
      'github' => 'View the code on GitHub',
      'post' => 'View the post on LinkedIn',
      'figma' => 'View the design in Figma',
    ),
    'image_alt' => 'Screenshot of ',
    'image_error' => 'This screenshot could not be loaded.',
    'zoom_loading' => 'Loading screenshot',
    'zoom_error_title' => 'This screenshot could not be loaded.',
    'zoom_error_text' => 'Please try again. If it still fails, go back to the page: all the details are there too.',
    'zoom_retry' => 'Try again',
    'zoom_close' => 'Back to the page',
    'zoom_label' => 'Screenshot at full size',
    'gallery_title' => 'Screens',
  ),
  'about' => 
  array (
    'title' => 'About me',
    'text' => 'I live in Mol and study Applied Computer Science, Application Development, at Thomas More. Outside school I climb: on the rope and bouldering. I like strategy games and build small apps for myself.',
    'experience_title' => 'Experience',
    'experience' => 
    array (
      0 => 
      array (
        'role' => 'Internship',
        'org' => 'Remmicom',
        'place' => 'Westmeerbeek',
        'period' => 'March–May 2027',
        'text' => '.NET/Angular',
      ),
      1 => 
      array (
        'role' => 'Sales assistant',
        'org' => 'Gamma',
        'place' => 'Mol, previously Balen',
        'period' => 'since July 2025',
        'text' => 'Cash register, helping customers with purchases and product questions, restocking shelves.',
      ),
      2 => 
      array (
        'role' => 'IT support',
        'org' => 'Dynamic Software',
        'place' => 'Ranst',
        'period' => 'July–September 2025',
        'text' => 'I installed and updated software for clients, fully remotely. I analysed logs and validated data in SQL databases, and wrote queries for data conversions. In an internal C# program I made client-specific changes.',
      ),
      3 => 
      array (
        'role' => 'Butcher\'s assistant',
        'org' => 'Carrefour',
        'place' => 'Mol',
        'period' => 'July 2024 – February 2025',
        'text' => '',
      ),
      4 => 
      array (
        'role' => 'Shelf stacker',
        'org' => 'Carrefour',
        'place' => 'Mol',
        'period' => 'July 2023',
        'text' => '',
      ),
      5 => 
      array (
        'role' => 'Factory worker',
        'org' => 'Vanhees Metalen',
        'place' => 'Lommel',
        'period' => '2022',
        'text' => '',
      ),
    ),
    'education_title' => 'Education',
    'education' => 
    array (
      0 => 
      array (
        'title' => 'Bachelor Applied Computer Science, Application Development',
        'org' => 'Thomas More',
        'period' => '2024–2027',
      ),
      1 => 
      array (
        'title' => 'Applied Computer Science',
        'org' => 'Sint-Jan Berghmanscollege',
        'period' => '2022–2024',
      ),
    ),
    'skills_title' => 'Skills',
    'skills_other' => 'Additional skills',
    'skills_other_list' => 'Qlik Sense, BPMN modelling, Basic networking, Jira, Scrum',
    'languages_title' => 'Languages',
    'languages' => 'Dutch (native), English (fluent), French (basic)',
    'photo_alt' => 'Photo of Pieter Jan Uytterhoeven',
    'skill_groups' => 
    array (
      'software' => 'Software',
      'web' => 'Web',
      'mobile' => 'Mobile and AR',
      'data' => 'Data and tools',
    ),
  ),
  'contact' => 
  array (
    'title' => 'Contact',
    'email' => 'Email',
    'linkedin' => 'LinkedIn',
    'github' => 'GitHub',
  ),
  'footer' => 
  array (
    'tagline' => 'Applied Computer Science student',
    'contact' => 'Contact',
    'top' => 'Back to top',
  ),
  'not_found' => 
  array (
    'title' => 'Page not found',
    'heading' => 'This page doesn\'t exist.',
    'text' => 'The link is wrong or the page has moved.',
    'home' => 'Go to the homepage',
  ),
);
