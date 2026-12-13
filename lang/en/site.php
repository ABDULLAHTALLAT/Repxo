<?php

/* Shared site copy: navigation, footer, WhatsApp, About and Contact pages */
return [
    'nav' => ['home' => 'Home', 'features' => 'Features', 'how' => 'How to use', 'faq' => 'FAQ', 'about' => 'About', 'contact' => 'Contact', 'login' => 'Sign in', 'dashboard' => 'Open dashboard', 'menu' => 'Menu', 'switch' => 'عربي', 'skip' => 'Skip to content'],
    'whatsapp' => ['label' => 'Chat on WhatsApp', 'msg' => 'Hello REPXO, I would like to know more about your gym management system.'],
    'footer' => ['tag' => 'Smart gym management — QR check-in, memberships, billing, workouts and nutrition.', 'pages' => 'Pages', 'talk' => 'Talk to us', 'rights' => 'All rights reserved.', 'built' => 'Made in Egypt for gyms everywhere.', 'design' => 'Design by', 'phone_label' => 'WhatsApp'],
    'about' => [
        'meta' => [
            'title' => 'About REPXO — Smart Gym Management Software Built in Egypt',
            'description' => 'Learn why REPXO exists: a free, open-source, bilingual gym management system with QR check-in, memberships, billing, workouts and nutrition, designed in Egypt by abdullah tallat.',
            'keywords' => 'about REPXO, gym software Egypt, gym management system, abdullah tallat, open source gym software',
        ],
        'hero' => ['eyebrow' => 'About REPXO', 'title_a' => 'Built for the people', 'title_b' => 'who run gyms.', 'sub' => 'REPXO started with a simple question: why do so many gyms still run on paper sign-in sheets, notebooks and chat groups? We built the system we wished every gym had.'],
        'story' => ['kicker' => 'Our story', 'title' => 'Why we built REPXO', 'paras' => [
            'Running a gym is a busy job. Between the front desk, the coaches, the payments and the members who just want to train, details slip: an expired subscription goes unnoticed, a workout plan is lost in a chat, a payment is written on the wrong page.',
            'REPXO puts all of that in one place. A two-second QR scan at the door. A clear view of who has paid and who is about to expire. Video workout plans and nutrition that members carry on their phones.',
            'We designed it for the Arabic-speaking world from day one, so Arabic is not an afterthought: every screen works in English and Arabic, left-to-right and right-to-left.',
        ]],
        'pillars' => ['kicker' => 'What guides us', 'title' => 'Mission, vision, promise', 'items' => [
            ['bi-bullseye', 'Mission', 'Give every gym, big or small, the tools of a modern fitness club without the enterprise price tag.'],
            ['bi-eye', 'Vision', 'A gym industry where owners spend their time coaching and growing, not chasing paperwork.'],
            ['bi-patch-check', 'Promise', 'Open source, self-hosted and honest: you own your system and your data.'],
        ]],
        'values' => ['kicker' => 'Our values', 'title' => 'What REPXO stands for', 'items' => [
            ['bi-lightning-charge-fill', 'Simple and fast', 'If it takes more than a few seconds at the front desk, we redesign it.'],
            ['bi-translate', 'Truly bilingual', 'English and Arabic are equals, with proper right-to-left layouts and fonts.'],
            ['bi-hdd-network', 'Yours to keep', 'Self-hosted, so your member data stays on your own server.'],
            ['bi-github', 'Open and honest', 'MIT-licensed code you can read, change and share.'],
        ]],
        'numbers' => [['9', 'modules in one system'], ['2', 'languages'], ['3', 'user roles'], ['100%', 'open source']],
        'designer' => ['kicker' => 'Design & development', 'title' => 'Designed by abdullah tallat', 'text' => 'The REPXO identity, interface and landing experience were designed by abdullah tallat. To see more of his work, visit his website.', 'cta' => 'Visit abdullahtallat.com'],
        'cta' => ['title' => 'Want REPXO in your gym?', 'text' => 'Message us on WhatsApp and we will help you get started.', 'primary' => 'Contact us', 'secondary' => 'View on GitHub'],
    ],
    'contact' => [
        'meta' => [
            'title' => 'Contact REPXO — WhatsApp, Email and Support for Your Gym',
            'description' => 'Contact the REPXO team on WhatsApp (+20 122 544 7438) or email. Ask about the gym management system, a demo, set-up help or custom features. Cairo, Egypt.',
            'keywords' => 'contact REPXO, gym software support, WhatsApp, gym management demo, Cairo Egypt',
        ],
        'hero' => ['eyebrow' => 'Contact us', 'title_a' => 'Let’s talk about', 'title_b' => 'your gym.', 'sub' => 'Questions, a demo, help with set-up or an idea for a feature? Pick the way that suits you. We usually reply the same day.'],
        'cards' => [
            ['bi-whatsapp', 'WhatsApp', 'The fastest way to reach us', 'phone'],
            ['bi-envelope-at', 'Email', 'For longer questions', 'email'],
            ['bi-globe2', 'Website', 'See more work and projects', 'site'],
            ['bi-geo-alt', 'Location', 'Where we are based', 'geo'],
        ],
        'form' => ['title' => 'Send us a message', 'sub' => 'Fill in the form and choose where to send it. Your message opens ready to send.', 'name' => 'Your name', 'phone' => 'Phone / WhatsApp', 'gym' => 'Gym name', 'topic' => 'I need help with', 'topics' => ['A demo of REPXO', 'Setting up REPXO', 'A custom feature', 'Something else'], 'message' => 'Your message', 'whatsapp' => 'Send on WhatsApp', 'email' => 'Send by email', 'required' => 'Please enter your name and message first.', 'note' => 'Nothing is stored on a server. The button opens WhatsApp or your email app with the text filled in.', 'subject' => 'REPXO inquiry', 'tpl' => ['Name', 'Phone', 'Gym', 'Topic']],
        'quick' => ['title' => 'Before you write', 'items' => [['Is REPXO free?', 'Yes, it is open source under the MIT license.'], ['Can you help me install it?', 'Yes, message us on WhatsApp and we will guide you.'], ['Do you build custom features?', 'Tell us what your gym needs and we will discuss it.']]],
    ],
];
