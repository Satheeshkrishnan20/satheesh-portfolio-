<?php
/**
 * Single source of truth for all site content.
 * Components consume these arrays via render helpers.
 */

return [

    'features' => [
        'testimonials' => false,
    ],

    'profile' => [
        'name'       => 'Satheesh K.',
        'role'       => 'Full Stack Developer · Equity Researcher · Content & SEO Strategist',
        'tagline'    => 'Engineering, research and content — under one accountable freelancer.',
        'location'   => 'Available worldwide · Remote',
        'email'      => 'satheeshkrishnan814@gmail.com',
        'phone'      => '+91 75028 79824',
        'whatsapp'   => 'https://wa.me/917502879824',
        'linkedin'   => 'https://www.linkedin.com/in/satheeshk20/',
        'github'     => 'https://github.com/Satheeshkrishnan20',
        'available'  => true,
        'response'   => 'Replies within 4 hours',
    ],

    'nav' => [
        ['label' => 'Impact',       'href' => '#impact'],
        ['label' => 'Stack',        'href' => '#stack'],
        ['label' => 'Work',         'href' => '#work'],
        ['label' => 'Services',     'href' => '#services'],
        ['label' => 'Process',      'href' => '#process'],
        ['label' => 'Testimonials', 'href' => '#testimonials'],
        ['label' => 'Contact',      'href' => '#contact'],
    ],

    'hero' => [
        'eyebrow'   => 'Engineering · Research · Content & SEO',
        'headline'  => 'I help businesses grow — through software, research and content.',
        'subhead'   => 'Full-stack development, equity research, and SEO-led content strategy — delivered end-to-end by one accountable operator who thinks in business outcomes, not deliverables.',
        'primaryCta'   => ['label' => 'Hire Me',       'href' => '#contact'],
        'secondaryCta' => ['label' => 'See My Work',   'href' => '#work'],
        'metrics' => [
            ['value' => '10+',   'label' => 'Projects finished'],
            ['value' => '40+',   'label' => 'Research reports'],
            ['value' => '200K+', 'label' => 'Organic visits driven'],
            ['value' => 'Open',  'label' => 'Freelance availability'],
        ],
    ],

    'impact' => [
        'title'    => 'Outcomes, not buzzwords',
        'subtitle' => 'Every engagement — software, research or content — ships toward a measurable business result: revenue, time saved, or clarity gained.',
        'items' => [
            [
                'metric' => '+34%',
                'label'  => 'Higher conversion',
                'detail' => 'Rebuilt a SaaS marketing site and onboarding flow — sign-ups jumped within 30 days.',
            ],
            [
                'metric' => '200K+',
                'label'  => 'Organic visits/month',
                'detail' => 'SEO + content system for a D2C brand — search traffic grew 6× over nine months.',
            ],
            [
                'metric' => '40+',
                'label'  => 'Equity research reports',
                'detail' => 'Sector deep-dives and company models used by retail and HNI investors for decisions.',
            ],
            [
                'metric' => '20 hrs/wk',
                'label'  => 'Manual work removed',
                'detail' => 'Automated invoicing, reporting and approvals for an operations team of 12.',
            ],
        ],
    ],

    'stack' => [
        'title'    => 'A focused, production-grade toolbox',
        'subtitle' => 'Deep in a few technologies, fluent in the rest. Chosen for stability, scale and hiring confidence.',
        'groups' => [
            'Backend' => [
                ['name' => 'PHP'],
                ['name' => 'Laravel'],
                ['name' => 'Node.js'],
                ['name' => 'REST & GraphQL APIs'],
                ['name' => 'MySQL'],
                ['name' => 'PostgreSQL'],
                ['name' => 'Redis'],
            ],
            'Frontend' => [
                ['name' => 'JavaScript (ES2024)'],
                ['name' => 'TypeScript'],
                ['name' => 'React'],
                ['name' => 'Next.js'],
                ['name' => 'Tailwind CSS'],
                ['name' => 'Alpine.js'],
            ],
            'Platform & Ops' => [
                ['name' => 'Linux'],
                ['name' => 'Nginx'],
                ['name' => 'Docker'],
                ['name' => 'Git & GitHub Actions'],
                ['name' => 'AWS · DigitalOcean'],
                ['name' => 'Stripe · Razorpay'],
            ],
        ],
    ],

    'projects' => [
        'title'    => 'Featured work',
        'subtitle' => 'A selection of recent client websites — each one solving a real business problem for a real brand.',
        'items' => [
            [
                'name'     => 'Narasu’s Coffee',
                'problem'  => 'A 100-year-old South Indian coffee brand needed a modern D2C channel — subscriptions, gifting and store locator — to complement its retail presence.',
                'solution' => 'Built a full e-commerce experience with product catalog, subscription engine, wallet & loyalty, wishlist, mobile-app integration and online payments.',
                'tech'     => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'Tailwind CSS', 'Razorpay'],
                'result'   => 'Heritage brand now sells direct, runs recurring subscriptions and gifting online.',
                'demo'     => 'https://narasuscoffee.in/',
                'tag'      => 'E-commerce · D2C',
            ],
            [
                'name'     => 'Green Divine',
                'problem'  => 'A Bengaluru-based premium artificial grass and vertical garden company needed a credible web presence to capture enquiries from architects, designers and homeowners pan-India.',
                'solution' => 'Designed and built a product-led catalog site with category gallery, project showcase, enquiry forms and a separate online store sub-domain for direct purchase.',
                'tech'     => ['PHP', 'MySQL', 'JavaScript', 'Tailwind CSS'],
                'result'   => 'Live brand site driving qualified leads and online sales across India.',
                'demo'     => 'https://greendivine.in/',
                'tag'      => 'B2C · Catalog & leads',
            ],
            [
                'name'     => 'Garuda Impex',
                'problem'  => 'A Mumbai-based auto engine-parts manufacturer needed an export-ready web presence to attract international bulk buyers and showcase OEM compatibility with major brands.',
                'solution' => 'Built a product-grid catalog with international enquiry forms, OEM brand carousel, deep-linked product pages and a blog layer for organic visibility.',
                'tech'     => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
                'result'   => 'Generating cross-border B2B enquiries; established credibility for export operations.',
                'demo'     => 'https://www.garudaimpex.in/',
                'tag'      => 'B2B · Export',
            ],
        ],
    ],

    'services' => [
        'title'    => 'Three tracks, one operator',
        'subtitle' => 'Engineering, equity research, and content & SEO — pick one or combine them. Same accountability, one point of contact.',
        'tracks' => [
            [
                'name'    => 'Engineering',
                'tagline' => 'Software that ships and scales',
                'items'   => [
                    [
                        'title'   => 'SaaS Development',
                        'detail'  => 'From idea to first paying customer — multi-tenancy, billing, auth, admin and analytics.',
                        'deliver' => 'MVP in 4–8 weeks',
                    ],
                    [
                        'title'   => 'Admin Dashboards & CRMs',
                        'detail'  => 'Internal tools that replace spreadsheets — roles, audit logs, reporting, automation.',
                        'deliver' => 'Typical build · 3–5 weeks',
                    ],
                    [
                        'title'   => 'API Development',
                        'detail'  => 'REST or GraphQL APIs designed for scale, versioning, security and clean documentation.',
                        'deliver' => 'Architected for 10× growth',
                    ],
                    [
                        'title'   => 'Business Automation',
                        'detail'  => 'Automate invoicing, reporting, notifications and approvals — replace human busywork.',
                        'deliver' => 'ROI in weeks',
                    ],
                ],
            ],
            [
                'name'    => 'Content & SEO',
                'tagline' => 'Growth through search and story',
                'items'   => [
                    [
                        'title'   => 'SEO Audits & Strategy',
                        'detail'  => 'Technical SEO, on-page, content architecture and a 90-day roadmap built around your actual revenue pages.',
                        'deliver' => 'Action plan in 7–10 days',
                    ],
                    [
                        'title'   => 'Long-form Content Production',
                        'detail'  => 'Search-driven blog content, pillar pages and thought-leadership — researched, written and optimized.',
                        'deliver' => 'Retainer or per-piece',
                    ],
                    [
                        'title'   => 'Brand Content Systems',
                        'detail'  => 'Editorial calendars, style guides, and content engines that keep your brand publishing consistently.',
                        'deliver' => 'Built to run without me',
                    ],
                    [
                        'title'   => 'Landing & Sales Pages',
                        'detail'  => 'High-conversion pages — copy, layout, SEO and code, all done end-to-end.',
                        'deliver' => 'Ship in 5–10 days',
                    ],
                ],
            ],
            [
                'name'    => 'Equity Research',
                'tagline' => 'Investment clarity from raw data',
                'items'   => [
                    [
                        'title'   => 'Company Deep-dives',
                        'detail'  => 'Business model, moat, financials, valuation and risks — written for investors who want a real thesis.',
                        'deliver' => 'Full report · 1–2 weeks',
                    ],
                    [
                        'title'   => 'Sector & Thematic Reports',
                        'detail'  => 'Industry structure, comparative analysis, growth drivers and key players, distilled into actionable insight.',
                        'deliver' => 'Bespoke scope',
                    ],
                    [
                        'title'   => 'Financial Modeling',
                        'detail'  => 'Three-statement models, DCF, scenario analysis — audit-ready and easy to update.',
                        'deliver' => 'Excel + documentation',
                    ],
                    [
                        'title'   => 'Research-backed Content',
                        'detail'  => 'Newsletters, market commentary and investor decks that combine research rigor with clear writing.',
                        'deliver' => 'Retainer available',
                    ],
                ],
            ],
        ],
    ],

    'trust' => [
        'title'    => 'Why clients keep coming back',
        'subtitle' => 'Six signals that separate a contractor you tolerate from a developer you rehire.',
        'items' => [
            [
                'title'  => 'Clear communication',
                'detail' => 'Weekly written updates, decisions documented, no jargon. You always know where the project stands.',
            ],
            [
                'title'  => 'Delivery speed',
                'detail' => 'Scoped milestones with realistic dates — and the discipline to actually hit them.',
            ],
            [
                'title'  => 'Long-term support',
                'detail' => 'Code you can hand to any developer. Retainers available for hosting, monitoring and iteration.',
            ],
            [
                'title'  => 'Clean, scalable code',
                'detail' => 'Reviewed against senior-engineering standards. Tests where they matter, no clever tricks.',
            ],
            [
                'title'  => 'Business understanding',
                'detail' => 'I ask about your customer, your pricing and your runway — not just your wireframes.',
            ],
            [
                'title'  => 'Single point of accountability',
                'detail' => 'No agency hand-offs. The person quoting the work is the person writing the code.',
            ],
        ],
    ],

    'process' => [
        'title'    => 'How we work together',
        'subtitle' => 'A repeatable four-step process — predictable for you, efficient for both of us.',
        'steps' => [
            [
                'step'   => '01',
                'title'  => 'Discovery',
                'detail' => 'A short paid discovery call. We map your goal, constraints, users and success metrics.',
            ],
            [
                'step'   => '02',
                'title'  => 'Planning',
                'detail' => 'You receive a written scope, milestone plan, timeline and fixed quote — no surprises.',
            ],
            [
                'step'   => '03',
                'title'  => 'Development',
                'detail' => 'Weekly demos, staging environment, daily commits. You see progress, not just promises.',
            ],
            [
                'step'   => '04',
                'title'  => 'Launch & Support',
                'detail' => 'Production deployment, monitoring, documentation, and an optional retainer for what comes next.',
            ],
        ],
    ],

    'testimonials' => [
        'title'    => 'What clients say',
        'subtitle' => 'Selected feedback from founders, operators, marketing leads and investors.',
        'items' => [
            [
                'quote'  => 'We replaced a six-figure SaaS contract with a custom platform that fits us exactly. Delivery was on time and the codebase is clean enough that our internal team owns it now.',
                'name'   => 'Priya R.',
                'role'   => 'CTO, B2B SaaS',
                'track'  => 'Engineering',
            ],
            [
                'quote'  => 'Our blog went from a side project to our top acquisition channel in two quarters. The SEO roadmap was the clearest one I have ever received — and the content actually got published.',
                'name'   => 'Rohit M.',
                'role'   => 'Head of Marketing, D2C Brand',
                'track'  => 'Content & SEO',
            ],
            [
                'quote'  => 'The research report read like it came from a sell-side desk, not a freelancer. Clear thesis, defensible numbers, and the model was easy to plug into our own work.',
                'name'   => 'Karthik N.',
                'role'   => 'Portfolio Manager, HNI Advisory',
                'track'  => 'Equity Research',
            ],
            [
                'quote'  => 'I have hired a lot of freelancers. This is the first one I have rehired three times — across software, content and research. Treats the project like an owner, not a contractor.',
                'name'   => 'Anika S.',
                'role'   => 'Founder, Early-stage Startup',
                'track'  => 'All tracks',
            ],
        ],
    ],

    'contact' => [
        'eyebrow' => 'Let’s talk',
        'title'   => 'Need a developer who understands both code and business?',
        'subtitle'=> 'Tell me about your project — scope, timeline, and the outcome that matters. You will hear back within 4 hours on a working day.',
        'cta'     => ['label' => 'Email me directly', 'href' => 'mailto:satheeshkrishnan814@gmail.com'],
        'channels' => [
            ['label' => 'Email',    'value' => 'Click here', 'href' => 'mailto:satheeshkrishnan814@gmail.com'],
            ['label' => 'WhatsApp', 'value' => 'Click here', 'href' => 'https://wa.me/917502879824'],
            ['label' => 'Phone',    'value' => 'Click here', 'href' => 'tel:+917502879824'],
            ['label' => 'LinkedIn', 'value' => 'Click here', 'href' => 'https://www.linkedin.com/in/satheeshk20/'],
            ['label' => 'GitHub',   'value' => 'Click here', 'href' => 'https://github.com/Satheeshkrishnan20'],
        ],
    ],
];
