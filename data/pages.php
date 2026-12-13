<?php
// San Bruno Water Damage Restoration — site and page data.
// Written fresh for this site. All visible copy is verbatim from the
// Google Doc "San Bruno Water Damage – Website Content" (28 tabs,
// 42,417 words, full read with includeTabsContent=true). Nothing here is
// invented: no street address, no Privacy content (no tab), no reviews,
// no rates beyond the doc's own cost range ($1,500 to $6,000, kept on the
// cost page only). Inner pages carry their OWN tab's full content verbatim.
// En dashes in the doc's neighbourhood lines are rendered as commas at
// build time; no word is changed. Button 1 shows ONLY the phone number;
// Button 2 ("Request Emergency Help") is its equal.

$SITE = [
    'brand'       => 'San Bruno Water Damage Restoration',
    'brand_small' => 'WATER DAMAGE RESTORATION',
    'city'        => 'San Bruno',
    'state'       => 'CA',
    'zip'         => '94066',
    'county'      => 'San Mateo County',
    'phone'       => '(650) 822-6798',
    'phone_href'  => 'tel:+16508226798',
    'phone_plain' => '6508226798',
    'hours'       => '24/7',
    'map_query'   => 'San Bruno, CA 94066',
    'url'         => 'https://www.sanbrunowaterdamagerestoration.us',
];

$HOME_META = [
    'title'       => 'Water Damage Restoration San Bruno, CA | 24/7 Crew',
    'description' => 'Water damage restoration in San Bruno, CA 94066. Water pulled out, homes dried and repaired, day or night. Call (650) 822-6798 for a crew now.',
    'eyebrow'     => 'WATER DAMAGE RESTORATION • SAN BRUNO, CALIFORNIA',
    'kicker'      => 'WATER DAMAGE RESTORATION • SAN BRUNO, CA 94066',
    'h1'          => 'Water Damage Restoration in San Bruno, CA',
    'intro'       => 'Water on the floor at 2 a.m. is not the time to compare websites. Whether it is a split supply line in Mills Park, rainwater in a Crestmoor garage or a floor drain backing up in Belle Air, our San Bruno crews pull the water out, dry the house properly and put the rooms back together. One phone call starts all of it.',
];

// Batch-1 content update 2026-12-13 (doc section 3): homepage copy is now
// block-based like inner pages. The doc's services section renders as
// written (14 services with descriptions + links); the old service cards,
// process cards, area-card strip, cost section, choosing section and
// business section are removed from the render (user decision 2026-12-13:
// no written list above cards duplication). $SERVICES/$AREAS stay: nav,
// footer, form options and schema still use them.
$HOME_QA = 'Water damage restoration in San Bruno is the full job after a leak or flood: the water is pumped out, walls and floors are dried with dehumidifiers until moisture readings are normal, mold is stopped, and the damaged parts are rebuilt. Call (650) 822-6798 and a crew is sent to your 94066 address right away, at any hour.';

$HOME_TRUST = [
    'Phone answered 24 hours, holidays too',
    'All of San Bruno 94066 and nearby Peninsula cities',
    'Daily moisture logs and photos for your adjuster',
    'Houses, condos, rentals and shops',
];

$HOME_CTA = 'Call (650) 822-6798 for a Crew Now';

$HOME_BLOCKS = [
    [
        'h2' => 'What should you do while the crew is on the way?',
    ],
    [
        'ul' => [
            'Close the main water valve. In most San Bruno houses it is in the garage, near the front wall or in the meter box by the sidewalk.',
            'Switch off breakers for wet rooms, but only if the panel is in a dry spot.',
            'Get rugs, papers and electronics up off the floor.',
            'Take photos of the leak and every wet room before anything gets moved.',
            'If the water came from a toilet or floor drain, keep kids and pets away from it.',
        ],
    ],
    [
        'p' => 'Shop vacs and fans will not reach water inside walls, under hardwood or in a crawl space. That part needs extraction and drying equipment.',
    ],
    [
        'h2' => 'Water damage services in San Bruno',
    ],
    [
        'p' => [
            'text' => 'Emergency water extraction. Pumps and extractors pull standing water out of carpet, hard floors and garages on the first visit. See emergency water extraction',
            'links' => [
                [
                    'anchor' => 'emergency water extraction',
                    'href' => '/emergency-water-extraction',
                    'pos' => 132,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Water mitigation and structural drying. Dehumidifiers, air movers and daily readings dry framing and subfloors, which matters in the fog belt where air alone will not do it. See water mitigation and structural drying',
            'links' => [
                [
                    'anchor' => 'water mitigation and structural drying',
                    'href' => '/structural-drying',
                    'pos' => 178,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Burst pipes. Original galvanized lines in 1950s homes rust from the inside and split. Read about burst pipe water damage',
            'links' => [
                [
                    'anchor' => 'burst pipe water damage',
                    'href' => '/burst-pipe-water-damage',
                    'pos' => 97,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Sewage backup cleanup. Toilet, floor drain and sewer lateral backups are removed, disinfected and dried. Read about sewage backup cleanup',
            'links' => [
                [
                    'anchor' => 'sewage backup cleanup',
                    'href' => '/sewage-backup-cleanup',
                    'pos' => 116,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Crawl space water. Water pooled under raised homes is pumped out and the soil and joists are dried. Read about crawl space water damage',
            'links' => [
                [
                    'anchor' => 'crawl space water damage',
                    'href' => '/crawl-space-water-damage',
                    'pos' => 111,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Storm and flood damage. Rain, creek overflow and blocked street drains near San Bruno Creek. See storm and flood damage restoration',
            'links' => [
                [
                    'anchor' => 'storm and flood damage restoration',
                    'href' => '/storm-flood-water-damage',
                    'pos' => 97,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Flooded garages and in-law units. Ground-level rooms on downhill lots take runoff first. See flooded garage and in-law unit cleanup',
            'links' => [
                [
                    'anchor' => 'flooded garage and in-law unit cleanup',
                    'href' => '/garage-in-law-unit-flooding',
                    'pos' => 93,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Roof leaks and ceiling damage. Wet insulation and sagging drywall after wind-driven rain. See roof leak and ceiling water damage',
            'links' => [
                [
                    'anchor' => 'roof leak and ceiling water damage',
                    'href' => '/roof-leak-ceiling-water-damage',
                    'pos' => 94,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Slab and hidden leaks. Warm floor spots, a high water bill or the sound of running water. See slab leak and hidden leak water damage',
            'links' => [
                [
                    'anchor' => 'slab leak and hidden leak water damage',
                    'href' => '/slab-leak-hidden-leak-water-damage',
                    'pos' => 94,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Water heaters and appliances. Tanks, washer hoses, dishwashers and fridge lines. See water heater and appliance leak cleanup',
            'links' => [
                [
                    'anchor' => 'water heater and appliance leak cleanup',
                    'href' => '/water-heater-appliance-leak',
                    'pos' => 85,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Mold remediation. Mold found after a leak is contained, removed and the moisture source fixed. See mold remediation',
            'links' => [
                [
                    'anchor' => 'mold remediation',
                    'href' => '/mold-remediation',
                    'pos' => 99,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Condos and apartments. Leaks between units in Shelter Creek and other buildings, with records for the HOA. See condo water damage restoration',
            'links' => [
                [
                    'anchor' => 'condo water damage restoration',
                    'href' => '/condo-water-damage',
                    'pos' => 111,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Businesses. After-hours work for shops on San Mateo Avenue and offices on El Camino Real. See commercial water damage restoration',
            'links' => [
                [
                    'anchor' => 'commercial water damage restoration',
                    'href' => '/commercial-water-damage',
                    'pos' => 94,
                ],
            ],
        ],
    ],
    [
        'p' => [
            'text' => 'Hardwood floors. Oak floors dried in place with floor mats before they cup. See hardwood floor water damage',
            'links' => [
                [
                    'anchor' => 'hardwood floor water damage',
                    'href' => '/hardwood-floor-water-damage',
                    'pos' => 80,
                ],
            ],
        ],
    ],
    [
        'h2' => 'Why do San Bruno homes get water damage so often?',
    ],
    [
        'p' => 'Most of the city was built between the 1940s and the 1960s, and that shows up in the kind of calls we get.',
    ],
    [
        'p' => 'Old pipes and sewer laterals. Galvanized supply pipes corrode until a joint gives out. Clay and cast iron laterals crack and let roots in, and the lateral from the house to the street main belongs to the owner.',
    ],
    [
        'p' => 'Raised homes over crawl spaces. Ranch houses in Crestmoor, Rollingwood and the western hills sit over bare soil. Rain runs downhill, collects underneath and stays there until someone notices a musty smell.',
    ],
    [
        'p' => 'Low streets near the creek. When heavy rain meets a high tide, San Bruno Creek backs up. Belle Air and the streets near 7th Avenue and SR-380 have flooded more than once.',
    ],
    [
        'p' => 'Fog that slows drying. The marine layer keeps the north and west sides of town cool and damp, so a wet wall here does not dry on its own. Dehumidifiers and moisture checks are the only reliable way.',
    ],
    [
        'h2' => 'How does a water damage restoration job work?',
    ],
    [
        'ul' => [
            'You call (650) 822-6798 and tell us what happened. A crew heads out with pumps, drying gear and protective equipment.',
            'The crew stops the source if it is still running, checks for electrical risk and maps moisture with meters and a thermal camera.',
            'Standing water is extracted from floors, carpet and any crawl space.',
            'Pad, swollen baseboards, soaked insulation and drywall below the waterline come out if they cannot be dried.',
            'Air movers and dehumidifiers run, with readings every day, usually for three to five days.',
            'Surfaces are cleaned and treated to stop mold.',
            'Drywall, trim, flooring and paint are put back.',
        ],
    ],
    [
        'h2' => 'Which water category is in my house?',
    ],
    [
        'p' => 'The IICRC S500 standard groups water by how dirty it is, and the category decides how the job is handled.',
    ],
    [
        'ul' => [
            'Category 1: clean water from a supply line, sink or rain.',
            'Category 2: gray water from a washer, dishwasher or a toilet overflow without waste.',
            'Category 3: sewage, creek water and outside floodwater. Porous materials it touches usually have to go.',
        ],
    ],
    [
        'p' => 'Clean water left sitting for a few days can turn into Category 3, so early extraction matters.',
    ],
    [
        'h2' => 'San Bruno neighborhoods we cover',
    ],
    [
        'ul' => [
            'San Bruno Park and downtown around San Mateo Avenue',
            'Belle Air and Lomita Park near SFO and the creek',
            'Crestmoor and Shelter Creek',
            'Rollingwood near I-280',
            'Portola Highlands and Pacific Heights in the western hills',
            'Mills Park and Huntington Park off El Camino Real',
            'Tanforan and Bayhill near the BART station',
        ],
    ],
    [
        'p' => [
            'text' => 'Full list on the service areas page',
            'links' => [
                [
                    'anchor' => 'service areas page',
                    'href' => '/service-areas',
                    'pos' => 17,
                ],
            ],
        ],
    ],
    [
        'h2' => 'Nearby Peninsula cities',
    ],
    [
        'ul' => [
            [
                'text' => 'South San Francisco 94080',
                'links' => [
                    [
                        'anchor' => 'South San Francisco 94080',
                        'href' => '/south-san-francisco-ca',
                        'pos' => 0,
                    ],
                ],
            ],
            [
                'text' => 'Millbrae 94030',
                'links' => [
                    [
                        'anchor' => 'Millbrae 94030',
                        'href' => '/millbrae-ca',
                        'pos' => 0,
                    ],
                ],
            ],
            [
                'text' => 'Pacifica 94044',
                'links' => [
                    [
                        'anchor' => 'Pacifica 94044',
                        'href' => '/pacifica-ca',
                        'pos' => 0,
                    ],
                ],
            ],
            [
                'text' => 'Burlingame 94010',
                'links' => [
                    [
                        'anchor' => 'Burlingame 94010',
                        'href' => '/burlingame-ca',
                        'pos' => 0,
                    ],
                ],
            ],
            [
                'text' => 'Brisbane 94005',
                'links' => [
                    [
                        'anchor' => 'Brisbane 94005',
                        'href' => '/brisbane-ca',
                        'pos' => 0,
                    ],
                ],
            ],
        ],
    ],
    [
        'h2' => 'Does homeowners insurance cover water damage in California?',
    ],
    [
        'p' => 'Sudden, accidental damage like a burst pipe or a failed water heater is usually covered. Slow leaks, poor upkeep and outside flooding are often excluded, and flood needs its own policy. Your policy decides it, not us. What we give you is the paperwork that helps a claim:',
    ],
    [
        'ul' => [
            'Photos of the source and every wet area before work starts',
            'Moisture readings from each day of drying',
            'A list of removed materials and damaged contents',
            'A written scope of the work',
        ],
    ],
    [
        'h2' => 'Before the rainy season',
    ],
    [
        'p' => [
            'text' => 'Most flooding in San Bruno comes between November and March. Clear gutters and the storm drain in front of your house, check that crawl space vents and foundation drains are open, test your sump pump and keep valuables off garage floors when a storm warning is out. Belle Air storm checklist',
            'links' => [
                [
                    'anchor' => 'Belle Air storm checklist',
                    'href' => '/resources/belle-air-storm-flood-checklist',
                    'pos' => 266,
                ],
            ],
        ],
    ],
    [
        'h2' => 'Water damage restoration FAQs',
    ],
    [
        'faq' => [
            'q' => 'How fast can a crew reach my San Bruno home?',
            'a' => [
                'The crew leaves as soon as you hang up. The line is answered day and night, weekends and holidays included.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'How long does it take to dry a house?',
            'a' => [
                'Three to five days for most homes. Crawl spaces, hardwood, sewage jobs and foggy neighborhoods can take longer.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'Can I clean it up myself?',
            'a' => [
                'A small clean spill on tile, yes. Water inside walls, under floors, in a crawl space or from sewage needs extraction and drying equipment.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'Will my carpet have to go?',
            'a' => [
                'Carpet wet with clean water can often be dried and kept. The pad is usually replaced. Carpet touched by sewage or floodwater is removed.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'How soon does mold start?',
            'a' => [
                'Within 24 to 72 hours on wet drywall, wood and carpet. San Bruno\'s damp air can make it faster.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'Who pays for a sewer backup in San Bruno?',
            'a' => [
                'The private lateral from the house to the city main belongs to the owner. A problem in the city main is the city\'s.',
            ],
        ],
    ],
    [
        'faq' => [
            'q' => 'Can you tell me the price on the phone?',
            'a' => [
                'Every job is different. The crew measures the damage first and walks you through the full scope before major work starts.',
            ],
        ],
    ],
];

$HOME_FINAL = [
    'h2'   => 'Call now for water damage restoration in San Bruno',
    'para' => 'Every hour water sits, more drywall and flooring soak it up. Call (650) 822-6798 and a crew starts extraction and drying anywhere in 94066 today.',
    'cta'  => 'Call (650) 822-6798, Day or Night',
];

// 14 services: nav, footer, form options, core_services() and schema.
// (Homepage cards removed in batch-1; card copy kept for reversibility.)
$SERVICES = [
    [
        'slug' => '/emergency-water-extraction',
        'nav'  => 'Emergency Water Extraction',
        'h3'   => 'Emergency Water Extraction in San Bruno',
        'body' => 'Truck-mounted and portable pumps remove standing water from carpet, pad, hard floors and garages, so drying can start the same visit.',
        'sentence' => 'Learn more about emergency water extraction',
        'anchor'   => 'emergency water extraction',
    ],
    [
        'slug' => '/structural-drying',
        'nav'  => 'Water Mitigation & Structural Drying',
        'h3'   => 'Water Mitigation and Structural Drying in San Bruno',
        'body' => 'Air movers, dehumidifiers and daily moisture readings dry walls, subfloors and framing to normal levels, which matters in a fog-belt climate where air rarely dries things on its own.',
        'sentence' => 'See water mitigation and structural drying',
        'anchor'   => 'water mitigation and structural drying',
    ],
    [
        'slug' => '/burst-pipe-water-damage',
        'nav'  => 'Burst Pipe Water Damage',
        'h3'   => 'Burst Pipe Water Damage in San Bruno',
        'body' => 'Many homes here still run on original galvanized supply lines that corrode from the inside and split without warning.',
        'sentence' => 'Read about burst pipe water damage cleanup',
        'anchor'   => 'burst pipe water damage',
    ],
    [
        'slug' => '/sewage-backup-cleanup',
        'nav'  => 'Sewage Backup Cleanup',
        'h3'   => 'Sewage Backup Cleanup in San Bruno',
        'body' => 'Category 3 water from a toilet, floor drain or failed sewer lateral is cleaned out, disinfected and dried with full protective gear.',
        'sentence' => 'Details on sewage backup cleanup',
        'anchor'   => 'sewage backup cleanup',
    ],
    [
        'slug' => '/crawl-space-water-damage',
        'nav'  => 'Crawl Space Water Damage',
        'h3'   => 'Crawl Space Water Damage in San Bruno',
        'body' => 'Raised ranch homes in Crestmoor, Rollingwood and along Skyline Boulevard often collect water underneath after heavy rain. That water is pumped out and the space is dried before it feeds mold into the floors above.',
        'sentence' => 'Read about crawl space water damage',
        'anchor'   => 'crawl space water damage',
    ],
    [
        'slug' => '/storm-flood-water-damage',
        'nav'  => 'Storm & Flood Damage Restoration',
        'h3'   => 'Storm and Flood Damage Restoration in San Bruno',
        'body' => 'Winter storms, high tides along San Bruno Creek and blocked street drains push water into homes and garages, especially in the lower parts of the city.',
        'sentence' => 'See storm and flood damage restoration',
        'anchor'   => 'storm and flood damage restoration',
    ],
    [
        'slug' => '/garage-in-law-unit-flooding',
        'nav'  => 'Flooded Garage & In-Law Unit Cleanup',
        'h3'   => 'Flooded Garage and In-Law Unit Cleanup in San Bruno',
        'body' => 'Downhill lots catch runoff from the streets above, and converted garages and in-law units sit right at ground level.',
        'sentence' => 'Learn about flooded garage and in-law unit cleanup',
        'anchor'   => 'flooded garage and in-law unit',
    ],
    [
        'slug' => '/roof-leak-ceiling-water-damage',
        'nav'  => 'Roof Leak & Ceiling Water Damage',
        'h3'   => 'Roof Leak and Ceiling Water Damage in San Bruno',
        'body' => 'Wind-driven rain off the western hills finds gaps in roofing and flashing, soaking attic insulation and staining ceilings.',
        'sentence' => 'Read about ceiling and roof leak water damage',
        'anchor'   => 'roof leak water damage',
    ],
    [
        'slug' => '/slab-leak-hidden-leak-water-damage',
        'nav'  => 'Slab Leak & Hidden Leak Water Damage',
        'h3'   => 'Slab Leak and Hidden Leak Water Damage in San Bruno',
        'body' => 'Warm spots on the floor, a rising water bill or the sound of running water with every tap closed can point to a leak under the slab or inside a wall.',
        'sentence' => 'See slab leak and hidden leak water damage',
        'anchor'   => 'slab leak and hidden leak',
    ],
    [
        'slug' => '/water-heater-appliance-leak',
        'nav'  => 'Water Heater & Appliance Leak Cleanup',
        'h3'   => 'Water Heater and Appliance Leak Cleanup in San Bruno',
        'body' => 'Failed water heaters in garages and closets, burst washing machine hoses, dishwasher leaks and refrigerator lines.',
        'sentence' => 'Learn about water heater and appliance leak cleanup',
        'anchor'   => 'water heater and appliance leak',
    ],
    [
        'slug' => '/mold-remediation',
        'nav'  => 'Mold Remediation',
        'h3'   => 'Mold Remediation in San Bruno',
        'body' => 'Mold can start growing on wet drywall and wood within two to three days. Affected materials are contained, removed and treated, and the moisture source is corrected.',
        'sentence' => 'Read about mold remediation',
        'anchor'   => 'mold remediation',
    ],
    [
        'slug' => '/condo-water-damage',
        'nav'  => 'Condo & Apartment Water Damage',
        'h3'   => 'Condo and Apartment Water Damage in San Bruno',
        'body' => 'Leaks that travel between units in Shelter Creek and other multi-unit buildings need careful moisture tracing and clear records for the owner and the HOA.',
        'sentence' => 'See condo water damage restoration',
        'anchor'   => 'condo water damage restoration',
    ],
    [
        'slug' => '/commercial-water-damage',
        'nav'  => 'Commercial Water Damage',
        'h3'   => 'Commercial Water Damage in San Bruno',
        'body' => 'Shops on San Mateo Avenue, restaurants and offices along El Camino Real, and businesses near Tanforan and Bayhill can schedule work after hours to keep doors open.',
        'sentence' => 'Learn about commercial water damage restoration',
        'anchor'   => 'commercial water damage restoration',
    ],
    [
        'slug' => '/hardwood-floor-water-damage',
        'nav'  => 'Hardwood Floor Water Damage',
        'h3'   => 'Hardwood Floor Water Damage in San Bruno',
        'body' => 'Original oak floors in post-war homes can often be dried in place with floor mat systems before they cup or buckle.',
        'sentence' => 'Read about hardwood floor water damage drying',
        'anchor'   => 'hardwood floor water damage',
    ],
];

$AREAS = [
    ['slug' => '/south-san-francisco-ca', 'city' => 'South San Francisco', 'zip' => '94080',
     'line' => 'South San Francisco, 94080', 'anchor' => 'South San Francisco'],
    ['slug' => '/millbrae-ca', 'city' => 'Millbrae', 'zip' => '94030',
     'line' => 'Millbrae, 94030', 'anchor' => 'Millbrae'],
    ['slug' => '/pacifica-ca', 'city' => 'Pacifica', 'zip' => '94044',
     'line' => 'Pacifica, 94044', 'anchor' => 'Pacifica'],
    ['slug' => '/burlingame-ca', 'city' => 'Burlingame', 'zip' => '94010',
     'line' => 'Burlingame, 94010', 'anchor' => 'Burlingame'],
    ['slug' => '/brisbane-ca', 'city' => 'Brisbane', 'zip' => '94005',
     'line' => 'Brisbane, 94005', 'anchor' => 'Brisbane'],
];

$COST_GUIDE = [
    'slug' => '/resources/water-damage-restoration-cost-san-bruno',
    'h1'   => 'How Much Does Water Damage Restoration Cost in San Bruno?',
];

$STORM_GUIDE = [
    'slug' => '/resources/belle-air-storm-flood-checklist',
    'h1'   => 'Belle Air Storm Flood Checklist',
];

// ---- Full tab content (rebuild 2026-11-12) ---------------------------
// One entry per inner page. 'blocks' renders in doc order: h2 / h3 / p /
// ul / faq. Paragraphs and list items carry their doc links as
// ['text' => ..., 'links' => [['anchor' => ..., 'href' => ...], ...]].
// FAQ items render as accordions; their Q&A also feed FAQPage schema.
$PAGE_CONTENT = [
    '/about' => [
        'type' => 'about',
        'kind' => 'about',
        'h1' => 'About Our San Bruno Water Damage Restoration Team',
        'meta' => [
            'title' => 'About Our San Bruno Water Damage Team | 24/7',
            'description' => 'Who we are and how we work: a 24/7 water damage restoration team serving San Bruno 94066 and the North Peninsula. Call (650) 822-6798.',
        ],
        'closing_cta' => 'Questions before you call? Call (650) 822-6798 anyway, it costs nothing to ask.',
        'blocks' => [
            [
                'p' => 'Water damage rarely shows up at a convenient time. It comes at 2 a.m. from a split supply line, during a January storm through a garage door, or as a slow leak nobody noticed behind a wall. Our San Bruno water damage restoration team was built for those moments: answering the phone around the clock, dispatching a crew immediately, and walking you through every step until your home or business is dry and repaired.',
            ],
            [
                'h2' => 'Who handles water damage restoration across San Bruno and the North Peninsula?',
            ],
            [
                'p' => 'A local restoration crew covering San Bruno 94066 and nearby South San Francisco, Millbrae, Pacifica, Burlingame and Brisbane handles extraction, drying, mold work and repairs, 24 hours a day.',
            ],
            [
                'p' => 'The Peninsula has its own set of water problems. Homes here are older than in most of the Bay Area, the fog keeps things damp, hillside streets send runoff downhill, and low neighborhoods near the Bay deal with creek backups during storms. Working in the same handful of cities every week means the crew knows what a crawl space under a Crestmoor ranch looks like after a storm, how sewer laterals in San Bruno Park tend to fail, and why a wet wall in Pacifica takes longer to dry than the same wall in San Jose.',
            ],
            [
                'h2' => 'What We Do',
            ],
            [
                'p' => 'The work covers the full path from the first call to the final coat of paint, so you are not left coordinating several different companies while your home sits torn apart.',
            ],
            [
                'ul' => [
                    'Emergency water extraction from floors, carpet, garages and crawl spaces',
                    'Structural drying with air movers, dehumidifiers and daily moisture readings',
                    'Burst pipe, slab leak and appliance leak cleanup',
                    'Sewage backup cleanup and sanitizing',
                    'Storm and flood water damage, including runoff into garages and in-law units',
                    'Roof leak and ceiling water damage',
                    'Mold remediation after water damage',
                    'Condo, apartment and commercial water damage',
                    'Hardwood floor drying and repairs after the dry-out',
                ],
            ],
            [
                'h2' => 'How We Work',
            ],
            [
                'p' => 'Every job, large or small, is run on the same handful of principles. They are simple, but they make the difference between a job that feels under control and one that feels chaotic.',
            ],
            [
                'p' => 'No job starts until you have seen the written scope.',
            ],
            [
                'h3' => 'A Crew Is Dispatched Immediately',
            ],
            [
                'p' => 'When you call (650) 822-6798, a real person answers, asks a few questions about what happened, and a crew is dispatched immediately with extraction and drying equipment. Nights, weekends and holidays work the same way.',
            ],
            [
                'h3' => 'We Measure Instead of Guessing',
            ],
            [
                'p' => 'Water travels further than it looks. Moisture meters and thermal imaging show how far it spread into walls, cabinets, subfloors and crawl spaces. Drying is tracked with readings every day until materials are back to normal, not just until the surface feels dry.',
            ],
            [
                'h3' => 'You Get a Written Scope',
            ],
            [
                'p' => 'Before any major tear-out or rebuild starts, you get a clear written scope of what needs to be done and why. If something can be dried and saved, it is saved.',
            ],
            [
                'h3' => 'Plain Language, No Pressure',
            ],
            [
                'p' => 'Water damage comes with a lot of jargon: categories, classes, mitigation, remediation. The crew explains what each step means for your home in plain terms, and you make the decisions.',
            ],
            [
                'h3' => 'Records You Can Use',
            ],
            [
                'p' => 'Photos, moisture logs, lists of removed materials and a final scope are kept for every job, so you have a clean record to share with your insurance adjuster, landlord, HOA or property manager.',
            ],
            [
                'h2' => 'Where We Work',
            ],
            [
                'p' => 'The crew covers every neighborhood in San Bruno, from San Bruno Park and Belle Air near the Bay to Crestmoor, Rollingwood, Portola Highlands and Pacific Heights in the hills. As a restoration company serving San Bruno CA and the surrounding cities, the team also works in:',
            ],
            [
                'ul' => [
                    'South San Francisco, 94080',
                    'Millbrae, 94030',
                    'Pacifica, 94044',
                    'Burlingame, 94010',
                    'Brisbane, 94005',
                ],
            ],
            [
                'p' => [
                    'text' => 'The full list is on the service areas page.',
                    'links' => [
                        [
                            'anchor' => 'service areas page',
                            'href' => '/service-areas',
                            'pos' => 43,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Homes, Condos and Businesses',
            ],
            [
                'p' => [
                    'text' => 'Most calls come from homeowners, but a large part of the work is in condos, apartments and rentals, where water moves between units and several people need the same information. On the commercial side, the crew works with shops, restaurants, offices and hotels that need to stay open while drying happens. Details are on the commercial water damage page.',
                    'links' => [
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 354,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Why Local Matters for Water Damage',
            ],
            [
                'p' => 'A restoration company serving San Bruno CA every week sees patterns that an out-of-area crew would miss. A few examples:',
            ],
            [
                'ul' => [
                    'Many homes here were built in the 1950s with galvanized supply pipes that are now failing from the inside.',
                    'Raised ranch homes in the hills often sit over crawl spaces that collect rainwater without anyone noticing.',
                    'The private sewer lateral from a house to the city main is the owner\'s responsibility in San Bruno, so backups are common in older homes.',
                    'Neighborhoods that drain to San Bruno Creek can flood when heavy rain lines up with a high tide.',
                    'Coastal fog slows drying, which means dehumidifiers matter more here than in drier parts of the Bay Area.',
                ],
            ],
            [
                'p' => 'Knowing these patterns helps the team find hidden moisture faster and recommend fixes that stop the same problem from coming back.',
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'Do you answer calls at night and on weekends?',
                    'a' => [
                        'Yes. The phone line at (650) 822-6798 is answered 24 hours a day, every day of the year, and a crew is dispatched immediately.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you handle the repairs after drying?',
                    'a' => [
                        'Yes. Drywall, baseboards, flooring and paint can be put back after the dry-out, so one team handles the job from start to finish.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with insurance companies?',
                    'a' => [
                        'The crew documents every job with photos, moisture readings and a written scope you can share with your adjuster. Coverage decisions are always between you and your insurance company.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'What makes you different from other water damage specialists on the Peninsula?',
                    'a' => [
                        'The focus is narrow on purpose: water damage in a small group of North Peninsula cities, measured drying, clear records, and plain explanations. You can decide for yourself whether that fits what you need.',
                    ],
                ],
            ],
        ],
        'eyebrow' => 'CRESTLINE PENINSULA RESTORATION • SAN BRUNO, CALIFORNIA',
        'crumb' => 'About',
    ],
    '/contact' => [
        'type' => 'contact',
        'kind' => 'contact',
        'h1' => 'Contact a San Bruno Water Damage Crew 24/7',
        'meta' => [
            'title' => 'Contact Water Damage Crew San Bruno | Call 24/7',
            'description' => 'Reach a San Bruno water damage crew any hour at (650) 822-6798. Burst pipes, sewage, floods and crawl spaces across 94066 and nearby cities.',
        ],
        'closing_cta' => [
            'text' => 'Ready to talk to someone? Call (650) 822-6798 now. If you can\'t call, use the form and we\'ll ring you back. See water damage restoration in San Bruno.',
            'links' => [
                [
                    'anchor' => 'water damage restoration in San Bruno',
                    'href' => '/',
                    'pos' => 112,
                ],
            ],
        ],
        'blocks' => [
            [
                'p' => 'Water damage gets worse every hour it sits. The fastest way to get help is to call. A real person answers around the clock, asks a few quick questions, and a crew is dispatched immediately to homes and businesses in San Bruno 94066 and the nearby North Peninsula cities.',
            ],
            [
                'h2' => 'How do you reach a water damage crew in San Bruno at night?',
            ],
            [
                'p' => 'Call (650) 822-6798. The line is answered 24 hours a day, including weekends and holidays, and a crew is dispatched immediately with extraction and drying equipment.',
            ],
            [
                'p' => 'Phone: (650) 822-6798',
            ],
            [
                'p' => 'Hours: Open 24 hours, 7 days a week. Calls answered by a person, nights, weekends and holidays.',
            ],
            [
                'p' => 'Service area: San Bruno and the North Peninsula',
            ],
            [
                'h2' => 'What to Have Ready When You Call',
            ],
            [
                'p' => 'You do not need all of this, but these details help the crew arrive with the right equipment:',
            ],
            [
                'ul' => [
                    'Your address and the best phone number to reach you',
                    'Where the water is coming from, if you know (pipe, toilet, water heater, roof, outside flooding, sewer drain)',
                    'Whether the water is still running or has been shut off',
                    'Roughly how many rooms or floors are wet',
                    'Whether there is a crawl space, basement or garage involved',
                    'Whether the water looks clean, gray or contains sewage',
                    'Whether anyone in the home is elderly, very young or has breathing problems',
                ],
            ],
            [
                'h2' => 'What Happens After You Call',
            ],
            [
                'h3' => 'Step 1: Quick Questions',
            ],
            [
                'p' => 'The person on the phone asks about the source, the size of the area and any safety concerns, and gives you simple steps to take until the crew arrives.',
            ],
            [
                'h3' => 'Step 2: Crew Dispatched',
            ],
            [
                'p' => 'A crew is dispatched immediately with pumps, air movers, dehumidifiers and protective gear.',
            ],
            [
                'h3' => 'Step 3: Inspection on Site',
            ],
            [
                'p' => 'The crew stops the source if it is still active, checks for electrical hazards and maps the moisture with meters and thermal imaging.',
            ],
            [
                'h3' => 'Step 4: Plan and Scope',
            ],
            [
                'p' => 'You get a clear explanation of what needs to be extracted, dried, removed or repaired, and a written scope before major work begins.',
            ],
            [
                'h2' => 'Steps to Take While You Wait',
            ],
            [
                'ul' => [
                    'Shut off the main water valve if the source is a pipe or fixture.',
                    'Turn off power to wet rooms at the breaker panel if you can do it without standing in water.',
                    'Move valuables, electronics and documents to a dry area.',
                    'Take photos and video of the damage before anything is moved.',
                    'Keep children and pets away from sewage or floodwater.',
                    'Do not use a household vacuum on standing water.',
                ],
            ],
            [
                'p' => [
                    'text' => 'More detail on what to do first is in the emergency water extraction guide.',
                    'links' => [
                        [
                            'anchor' => 'emergency water extraction',
                            'href' => '/emergency-water-extraction',
                            'pos' => 75,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Areas We Serve',
            ],
            [
                'p' => 'The crew works in every San Bruno neighborhood and in these nearby cities:',
            ],
            [
                'ul' => [
                    'San Bruno, 94066',
                    'South San Francisco, 94080',
                    'Millbrae, 94030',
                    'Pacifica, 94044',
                    'Burlingame, 94010',
                    'Brisbane, 94005',
                ],
            ],
            [
                'p' => [
                    'text' => 'See the neighborhood list on the service areas page.',
                    'links' => [
                        [
                            'anchor' => 'service areas page',
                            'href' => '/service-areas',
                            'pos' => 52,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Emergency Water Damage Phone for San Bruno, CA',
            ],
            [
                'p' => 'Save this number in your phone now so you have it when you need it. The emergency water damage phone for San Bruno, CA is (650) 822-6798, and it works for every kind of water problem:',
            ],
            [
                'ul' => [
                    'Burst and leaking pipes',
                    'Sewage and sewer backups',
                    'Storm and flood water',
                    'Crawl space and garage flooding',
                    'Roof leaks and wet ceilings',
                    'Water heater and appliance leaks',
                    'Mold after water damage',
                    'Condo, apartment and commercial losses',
                ],
            ],
            [
                'h2' => 'Contact FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Is the 24/7 water damage hotline really answered at night?',
                    'a' => [
                        'Yes. Calls to (650) 822-6798 are answered around the clock, and a crew is dispatched immediately, including on holidays.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I call if I am not sure the damage is serious?',
                    'a' => [
                        'Yes. Describe what you see and the person on the phone will tell you whether it needs a crew right away or whether it can wait.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you serve businesses as well as homes?',
                    'a' => [
                        'Yes. Homes, condos, apartments, offices, shops and restaurants are all covered.',
                    ],
                ],
            ],
        ],
        'eyebrow' => 'EMERGENCY WATER DAMAGE HELP • SAN BRUNO, CALIFORNIA',
        'crumb' => 'Contact',
    ],
    '/service-areas' => [
        'type' => 'area-hub',
        'kind' => 'area-hub',
        'h1' => 'Water Damage Service Areas Around San Bruno, CA',
        'meta' => [
            'title' => 'Water Damage Service Areas San Bruno | North Peninsula',
            'description' => 'Water damage help in all San Bruno neighborhoods plus South San Francisco, Millbrae, Pacifica, Burlingame and Brisbane. Call (650) 822-6798.',
        ],
        'closing_cta' => 'Not sure if we cover your street? Call (650) 822-6798 and ask.',
        'blocks' => [
            [
                'p' => 'From the flats by SFO to the hillside streets off Skyline Boulevard, our water damage service areas cover all of San Bruno 94066 and five neighboring Peninsula cities. A crew is dispatched immediately, day or night, for burst pipes, sewer backups, storm flooding, crawl space water and more.',
            ],
            [
                'h2' => 'Which neighborhoods and nearby cities does the San Bruno crew cover?',
            ],
            [
                'p' => 'The crew covers every neighborhood in San Bruno 94066, plus South San Francisco, Millbrae, Pacifica, Burlingame and Brisbane, with 24/7 response for homes and businesses.',
            ],
            [
                'p' => 'The North Peninsula is a compact area, but water damage looks different from one neighborhood to the next. Older homes near downtown deal with failing pipes and sewer laterals. Low areas near the Bay deal with creek backups during storms. Hillside homes deal with runoff and crawl space water. Coastal neighborhoods deal with fog and slow drying. Knowing these differences helps the crew find hidden moisture faster.',
            ],
            [
                'h2' => 'San Bruno Neighborhoods We Serve',
            ],
            [
                'h3' => 'San Bruno Park and Downtown',
            ],
            [
                'p' => 'The city\'s oldest area, around San Mateo Avenue and the downtown blocks, has homes from the 1920s through the 1950s. Common calls here are burst galvanized pipes, cast iron drain leaks and sewer lateral backups.',
            ],
            [
                'h3' => 'Belle Air and Lomita Park',
            ],
            [
                'p' => 'These low-lying neighborhoods near SFO and San Bruno Creek see storm water, street flooding and backups when heavy rain lines up with high tides. Garages and ground floors take the most damage.',
            ],
            [
                'h3' => 'Crestmoor and Shelter Creek',
            ],
            [
                'p' => 'Mid-century ranches on hillside lots and the Shelter Creek condominiums. Crawl space water, downhill runoff and unit-to-unit leaks are the main problems here.',
            ],
            [
                'h3' => 'Rollingwood',
            ],
            [
                'p' => 'Ranch homes from the 1950s and 1960s on hilly streets near I-280. Crawl spaces, roof leaks from wind-driven rain and older plumbing are common.',
            ],
            [
                'h3' => 'Portola Highlands',
            ],
            [
                'p' => 'Larger 1960s homes in the western hills backing onto open space. Runoff, crawl spaces and fog-related moisture show up often.',
            ],
            [
                'h3' => 'Mills Park and Huntington Park',
            ],
            [
                'p' => 'Some of the city\'s first suburban neighborhoods, close to El Camino Real. Older pipes, hardwood floors and slab or hidden leaks are typical calls.',
            ],
            [
                'h3' => 'Pacific Heights',
            ],
            [
                'p' => 'Hillside homes on the western edge of town where storm runoff and foggy conditions combine.',
            ],
            [
                'h3' => 'Tanforan and Bayhill',
            ],
            [
                'p' => 'Shopping, offices and apartment buildings near the San Bruno BART station, where commercial and multi-unit water damage is the main concern.',
            ],
            [
                'h2' => 'Nearby Cities We Serve',
            ],
            [
                'h3' => 'South San Francisco, 94080',
            ],
            [
                'p' => [
                    'text' => 'Homes in the hills around Westborough and Serra Highlands, the Grand Avenue downtown, and a large commercial and biotech area east of US-101. Storm flooding along Colma Creek and commercial losses are common. See water damage restoration in South San Francisco.',
                    'links' => [
                        [
                            'anchor' => 'South San Francisco',
                            'href' => '/south-san-francisco-ca',
                            'pos' => 261,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Millbrae, 94030',
            ],
            [
                'p' => [
                    'text' => 'Hillside neighborhoods, Broadway and El Camino Real, and condos near the BART and Caltrain station. Downhill runoff and multi-unit leaks show up often. See water damage restoration in Millbrae.',
                    'links' => [
                        [
                            'anchor' => 'Millbrae',
                            'href' => '/millbrae-ca',
                            'pos' => 193,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Pacifica, 94044',
            ],
            [
                'p' => [
                    'text' => 'Linda Mar, Sharp Park, Rockaway Beach and Pedro Point along Highway 1. Coastal fog, crawl spaces and creek flooding make mold a constant concern. See water damage restoration in Pacifica.',
                    'links' => [
                        [
                            'anchor' => 'Pacifica',
                            'href' => '/pacifica-ca',
                            'pos' => 187,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Burlingame, 94010',
            ],
            [
                'p' => [
                    'text' => 'Older homes with basements and hardwood floors, plus the Burlingame Avenue and Broadway business districts and hotels along the Bayfront. See water damage restoration in Burlingame.',
                    'links' => [
                        [
                            'anchor' => 'Burlingame',
                            'href' => '/burlingame-ca',
                            'pos' => 181,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Brisbane, 94005',
            ],
            [
                'p' => [
                    'text' => 'A small hillside town on the slopes of San Bruno Mountain, with offices at Sierra Point and homes in Central Brisbane that catch heavy runoff. See water damage restoration in Brisbane.',
                    'links' => [
                        [
                            'anchor' => 'Brisbane',
                            'href' => '/brisbane-ca',
                            'pos' => 184,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Water Damage Restoration Across the North Peninsula, CA',
            ],
            [
                'p' => 'Every service is available in every city on this page. Water damage restoration across the North Peninsula, CA includes:',
            ],
            [
                'ul' => [
                    [
                        'text' => 'Emergency water extraction',
                        'links' => [
                            [
                                'anchor' => 'Emergency water extraction',
                                'href' => '/emergency-water-extraction',
                                'pos' => 27,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Structural drying and water mitigation',
                        'links' => [
                            [
                                'anchor' => 'Structural drying',
                                'href' => '/structural-drying',
                                'pos' => 39,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Burst pipe water damage',
                        'links' => [
                            [
                                'anchor' => 'Burst pipe water damage',
                                'href' => '/burst-pipe-water-damage',
                                'pos' => 24,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Sewage backup cleanup',
                        'links' => [
                            [
                                'anchor' => 'Sewage backup cleanup',
                                'href' => '/sewage-backup-cleanup',
                                'pos' => 22,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Crawl space water damage',
                        'links' => [
                            [
                                'anchor' => 'Crawl space water damage',
                                'href' => '/crawl-space-water-damage',
                                'pos' => 25,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Storm and flood damage',
                        'links' => [
                            [
                                'anchor' => 'Storm and flood damage',
                                'href' => '/storm-flood-water-damage',
                                'pos' => 23,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Mold remediation',
                        'links' => [
                            [
                                'anchor' => 'Mold remediation',
                                'href' => '/mold-remediation',
                                'pos' => 17,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Commercial water damage',
                        'links' => [
                            [
                                'anchor' => 'Commercial water damage',
                                'href' => '/commercial-water-damage',
                                'pos' => 24,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Not Sure If You Are in Our Area?',
            ],
            [
                'p' => 'If your home or business is close to any of these water damage service areas in San Bruno and the surrounding cities, call (650) 822-6798 and ask. Nearby parts of San Mateo County outside these ZIP codes can often be covered as well, depending on the job.',
            ],
            [
                'h2' => 'Service Area FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How far outside San Bruno do you travel?',
                    'a' => [
                        'The crew regularly covers South San Francisco, Millbrae, Pacifica, Burlingame and Brisbane. For other San Mateo County water damage calls, ask when you phone in.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is response the same in every city?',
                    'a' => [
                        'Yes. In every city on this page a crew is dispatched immediately after your call, at any hour.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you serve commercial properties in all of these areas?',
                    'a' => [
                        'Yes. Offices, shops, restaurants, hotels and multi-unit buildings are covered across the whole service area.',
                    ],
                ],
            ],
        ],
        'eyebrow' => 'WATER DAMAGE SERVICE AREAS • SAN BRUNO, CALIFORNIA',
        'crumb' => 'Service Areas',
    ],
    '/emergency-water-extraction' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Emergency Water Extraction in San Bruno, CA',
        'meta' => [
            'title' => 'Emergency Water Extraction San Bruno | 24/7 Removal',
            'description' => 'Standing water in your San Bruno home? Truck-mounted pumps pull it out of carpet, floors, garages and crawl spaces. Call (650) 822-6798 any hour.',
        ],
        'kicker' => 'WATER EXTRACTION • SAN BRUNO, CA',
        'quick_answer' => 'Standing water should be removed within the first few hours. Drywall starts wicking water within minutes and mold can begin in 24 to 72 hours. A San Bruno extraction crew pumps the water out the same visit so drying can start that day. Call (650) 822-6798.',
        'intro' => [
            'A washing machine hose lets go, a storm fills the garage, or the carpet squishes after a pipe split overnight. Extraction is the first step, and it decides how much of the room has to be torn out later. The more water that comes out with equipment, the less has to be dried out of walls and floors over the next few days.',
        ],
        'trust' => [
            'Truck-mounted and portable units',
            'Upstairs condos and tight hallways reached',
            'Moisture checked after every extraction',
            'Crew sent any hour',
        ],
        'cta' => 'Get Water Out Now: (650) 822-6798',
        'schema' => [
            'service_type' => 'Emergency water extraction',
        ],
        'blocks' => [
            [
                'h2' => 'When do you need water removal?',
            ],
            [
                'ul' => [
                    'Water standing on floors, in the garage or under the house',
                    'Carpet that squishes when you step on it',
                    'Water dripping through a ceiling or light fixture',
                    'A burst pipe, failed water heater or broken washer hose',
                    'Sewage coming up a toilet, shower or floor drain',
                    'Rain coming in under doors or through foundation walls',
                ],
            ],
            [
                'h2' => 'What equipment is used?',
            ],
            [
                'ul' => [
                    'Truck-mounted extractors for whole floors, garages and large spaces',
                    'Portable extractors for condos, stairs and closets',
                    'Submersible pumps when water is several inches deep',
                    'Weighted carpet tools that press water out of carpet and pad',
                    'Moisture meters and thermal cameras to find water under cabinets and behind baseboards',
                ],
            ],
            [
                'h2' => 'Where does water hide in San Bruno homes?',
            ],
            [
                'p' => 'Under carpet pad. Old pad holds a lot of water. Most of it can be pulled out, but soaked pad is usually replaced.',
            ],
            [
                'p' => [
                    'text' => 'Under raised floors. In Crestmoor and Rollingwood ranch homes, water drips through the subfloor onto the soil below. See crawl space water damage',
                    'links' => [
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 121,
                        ],
                    ],
                ],
            ],
            [
                'p' => 'In garages and in-law units. Ground-level rooms catch street and driveway runoff first.',
            ],
            [
                'p' => 'Behind cabinets and drywall. Water gets trapped under cabinet bases and climbs drywall several inches above the line you can see.',
            ],
            [
                'h2' => 'How is each floor type handled?',
            ],
            [
                'ul' => [
                    'Carpet: clean-water carpet can often be extracted and dried in place. Sewage or floodwater carpet is removed.',
                    [
                        'text' => 'Hardwood: fast extraction, then drying mats to pull water out before the boards cup. See hardwood floor water damage',
                        'links' => [
                            [
                                'anchor' => 'hardwood floor water damage',
                                'href' => '/hardwood-floor-water-damage',
                                'pos' => 89,
                            ],
                        ],
                    ],
                    'Tile and vinyl: water slips through grout and seams, so the subfloor is checked with a meter.',
                    'Concrete: extracted, squeegeed and dried so moisture does not move into walls.',
                ],
            ],
            [
                'h2' => 'What happens after extraction?',
            ],
            [
                'p' => [
                    'text' => 'Extraction gets the bulk water out. The water inside drywall, framing and subfloor comes out over the next few days with dehumidifiers and air movers. That part is explained on water mitigation and structural drying',
                    'links' => [
                        [
                            'anchor' => 'water mitigation and structural drying',
                            'href' => '/structural-drying',
                            'pos' => 177,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Upstairs and condo leaks',
            ],
            [
                'p' => 'Water on an upper floor travels down into the ceiling below and along joists. Portable units go up the stairs, and the crew checks the unit or room below at the same time. In Shelter Creek and similar buildings, reaching the unit below early can save its ceiling.',
            ],
            [
                'h2' => 'Extraction FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How long does water extraction take?',
                    'a' => [
                        'One to three hours for a single room. A full floor, garage or crawl space takes longer, then drying runs for several days.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is a shop vac enough?',
                    'a' => [
                        'For a small spill on a hard floor, yes. It cannot pull water out of pad, subfloor or wall cavities.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can my carpet be saved?',
                    'a' => [
                        'Often, if the water was clean. The pad is usually replaced.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you pump out crawl spaces?',
                    'a' => [
                        'Yes. The water is pumped out and the space is dried to protect the floor framing.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'What should I avoid doing?',
                    'a' => [
                        'Don\'t use a household vacuum on water, don\'t walk through sewage or floodwater, and don\'t turn on ceiling lights if water is coming through them.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Need water out of your home tonight? Call (650) 822-6798 and an extraction crew heads to San Bruno now. For the full process from extraction to repairs, see our water damage restoration in San Bruno page.',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 161,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/structural-drying' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Water Mitigation and Structural Drying in San Bruno',
        'meta' => [
            'title' => 'Water Mitigation San Bruno, CA | Structural Drying',
            'description' => 'Water mitigation in San Bruno, CA. Dehumidifiers, air movers and daily moisture readings dry walls, subfloors and framing. Call (650) 822-6798.',
        ],
        'kicker' => 'WATER MITIGATION • SAN BRUNO, CA',
        'quick_answer' => 'Water mitigation stops a leak from spreading: water is extracted, materials that cannot be saved are removed, and the house is dried with dehumidifiers until moisture readings match dry areas. In San Bruno that usually takes three to five days, longer for crawl spaces, hardwood and plaster. Call (650) 822-6798 to start.',
        'intro' => [
            'The floor looks dry, but the bottom of the drywall, the subfloor and the framing are still holding water. That hidden water is what turns a pipe leak into a mold job. Our crews set up drying equipment, read moisture every day and keep going until the numbers say the house is dry.',
        ],
        'trust' => [
            'Daily readings with photos',
            'Drying logs your adjuster can use',
            'Containment so the rest of the house stays livable',
            'Plaster, hardwood and crawl space drying',
        ],
        'cta' => 'Start Drying Today: (650) 822-6798',
        'schema' => [
            'service_type' => 'Water mitigation and structural drying',
        ],
        'blocks' => [
            [
                'h2' => 'Why won\'t open windows dry a San Bruno house?',
            ],
            [
                'p' => 'The marine layer keeps outside air cool and close to saturated for much of the year, especially on the north and west sides of town. Opening windows can bring more moisture in. Drying here depends on closed rooms, dehumidifiers and measuring.',
            ],
            [
                'h2' => 'What mitigation includes',
            ],
            [
                'ul' => [
                    'Stopping or isolating the water source',
                    'Extracting standing water',
                    'Removing wet pad, swollen baseboards and soaked insulation',
                    'Drilling small holes or making flood cuts where water is trapped in walls',
                    'Setting up air movers and dehumidifiers',
                    'Treating surfaces to stop mold',
                    'Reading moisture every day until materials are back to normal',
                ],
            ],
            [
                'p' => 'Restoration, meaning new drywall, flooring and paint, comes after mitigation is finished.',
            ],
            [
                'h2' => 'How the drying equipment works',
            ],
            [
                'p' => 'Air movers blow across wet surfaces so water evaporates faster. Dehumidifiers pull that moisture out of the air, otherwise it just moves from the floor into the walls. Wall cavity drying pushes dry air through small holes so drywall and cabinets can often stay. Floor mats pull water up through hardwood. Plastic containment keeps the drying zone small so the equipment works faster.',
            ],
            [
                'h2' => 'What slows drying in San Bruno',
            ],
            [
                'ul' => [
                    'Fog and damp air in the northern and western neighborhoods',
                    'Crawl space soil under raised homes in Crestmoor and Rollingwood',
                    'Plaster walls and original oak floors in post-war houses',
                    'Cold rooms, where evaporation slows down',
                ],
            ],
            [
                'h2' => 'When is drying actually finished?',
            ],
            [
                'p' => 'When readings inside the wet materials match readings from dry areas of the same house. Each day the crew measures walls, floors, framing and cabinets, records temperature and humidity, moves equipment to slow spots and logs it all. You can ask to see the readings on any visit.',
            ],
            [
                'h2' => 'What can usually be saved',
            ],
            [
                'ul' => [
                    'Drywall wet for a short time with clean water',
                    'Framing and subfloors',
                    'Hardwood caught early',
                    'Cabinets dried from inside and underneath',
                    'Clean-water carpet (pad usually replaced)',
                ],
            ],
            [
                'p' => 'What usually goes: anything soaked by sewage or floodwater, soaked insulation, swollen particleboard and drywall that already has mold.',
            ],
            [
                'h2' => 'Condos, rentals and businesses',
            ],
            [
                'p' => [
                    'text' => 'In Shelter Creek and other buildings, water often reaches the unit below, so drying is planned across units and the logs show the HOA who was affected. For shops and offices on El Camino Real, drying can run in sections so you stay open. See condo water damage and commercial water damage',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 242,
                        ],
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 265,
                        ],
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'If mold has already started, it is contained and removed as part of the job. See mold remediation',
                    'links' => [
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 81,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Living with the equipment',
            ],
            [
                'ul' => [
                    'Keep doors and plastic sheeting closed',
                    'Leave the machines on, even overnight',
                    'Keep windows shut unless the crew says otherwise',
                    'Keep kids and pets away from cords',
                ],
            ],
            [
                'h2' => 'Water mitigation FAQs',
            ],
            [
                'faq' => [
                    'q' => 'What is the difference between mitigation and restoration?',
                    'a' => [
                        'Mitigation stops the damage: extraction, removal and drying. Restoration is the rebuild after it.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I dry the house with fans?',
                    'a' => [
                        'Not reliably here. Fans without dehumidifiers move moisture around, and damp outside air keeps materials wet.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do the walls have to be opened?',
                    'a' => [
                        'Not always. Small drying holes are often enough. Walls are cut when insulation is soaked, water was dirty or readings won\'t drop.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why does my job take longer than three days?',
                    'a' => [
                        'Hardwood, plaster, concrete and crawl space soil hold water tightly. The IICRC calls these Class 4 losses, and they need more time.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does the equipment raise my power bill?',
                    'a' => [
                        'A little, for the days it runs. Keep track of it, since many policies include it in the claim.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'The sooner drying starts, the less gets torn out. Call (650) 822-6798 and a drying crew can set up in your San Bruno home today. This is one part of our water damage restoration in San Bruno service.',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 153,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/burst-pipe-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Burst Pipe Water Damage Cleanup in San Bruno',
        'meta' => [
            'title' => 'Burst Pipe Water Damage San Bruno | 24/7 Cleanup',
            'description' => 'Pipe burst in your San Bruno home? Water extracted, walls and floors dried, damage repaired. Shut the main valve and call (650) 822-6798 now.',
        ],
        'kicker' => 'BURST PIPE CLEANUP • SAN BRUNO, CA',
        'quick_answer' => 'Shut the main water valve, switch off power to wet rooms, take photos and call (650) 822-6798. In older San Bruno homes most bursts come from galvanized pipes that rust from the inside. The crew extracts the water, dries the walls and floors, and repairs the damage once everything is dry.',
        'intro' => [
            'A pipe in the hallway wall, the crawl space or the ceiling gives out and water spreads fast. In homes built in the 1950s this is one of the most common calls we get. The first few hours decide how much drywall and flooring can be saved.',
        ],
        'trust' => [
            'Crew sent the moment you call',
            'Crawl space, wall and ceiling bursts',
            'Photos and moisture logs for the claim',
            'Repairs after drying',
        ],
        'cta' => 'Pipe Burst? Call (650) 822-6798',
        'schema' => [
            'service_type' => 'Burst pipe water damage cleanup',
        ],
        'blocks' => [
            [
                'h2' => 'Why do pipes burst in San Bruno\'s older homes?',
            ],
            [
                'p' => 'Much of the city went up between the 1940s and 1960s, when galvanized steel was standard. Over 60 years the zinc coating wears off, the steel corrodes from the inside and threaded joints get thin. A leak often starts small in a crawl space or wall, then fails all at once.',
            ],
            [
                'h2' => 'Warning signs before a pipe fails',
            ],
            [
                'ul' => [
                    'Low pressure at several taps',
                    'Rusty water when a tap first opens',
                    'Small stains on walls or ceilings',
                    'Running water sound with everything off',
                    'A water bill that jumps for no reason',
                ],
            ],
            [
                'p' => [
                    'text' => 'More on this in old pipe warning signs',
                    'links' => [
                        [
                            'anchor' => 'old pipe warning signs',
                            'href' => '/resources/old-pipe-warning-signs-san-bruno',
                            'pos' => 16,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'What to do the moment a pipe bursts',
            ],
            [
                'ul' => [
                    'Close the main valve, usually in the garage, near the front wall or at the meter box. Turn it clockwise until it stops.',
                    'Switch off breakers for wet rooms if the panel is dry to reach.',
                    'Open a low faucet to drain what is left in the lines.',
                    'Move electronics, rugs and papers out.',
                    'Photograph the pipe and every wet room.',
                    'Call (650) 822-6798.',
                ],
            ],
            [
                'h2' => 'What the cleanup crew does',
            ],
            [
                'ul' => [
                    'Confirms the water is off and the area is safe',
                    'Extracts water from floors, carpet and crawl spaces',
                    'Maps moisture in walls, ceilings, cabinets and subfloor',
                    'Removes soaked pad and swollen baseboards',
                    'Sets up drying with daily readings',
                    'Treats wet areas against mold',
                    'Repairs drywall, flooring and finishes once dry',
                ],
            ],
            [
                'p' => 'The pipe itself is fixed by your plumber. Drying can start right away while that is arranged.',
            ],
            [
                'h2' => 'Where pipes burst in San Bruno homes',
            ],
            [
                'p' => [
                    'text' => 'Under raised floors. Supply lines run through crawl spaces in Crestmoor and Rollingwood, and a leak there soaks soil and framing unseen. See crawl space water damage',
                    'links' => [
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 141,
                        ],
                    ],
                ],
            ],
            [
                'p' => 'Inside walls. A slow leak between bathrooms can soak drywall and insulation for days.',
            ],
            [
                'p' => 'Above ceilings. In two-story homes and Shelter Creek condos, water comes through light fixtures and drywall.',
            ],
            [
                'p' => [
                    'text' => 'Under slabs. In the flats, a slab leak shows up as warm spots or wet flooring. See slab leak water damage',
                    'links' => [
                        [
                            'anchor' => 'slab leak water damage',
                            'href' => '/slab-leak-hidden-leak-water-damage',
                            'pos' => 83,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'The first 48 hours',
            ],
            [
                'ul' => [
                    'First hour: water spreads and soaks pad, baseboards and the bottom of drywall.',
                    'Hours 1 to 6: drywall wicks upward and water reaches the ceiling below or the crawl space. This is when extraction saves the most.',
                    'Hours 6 to 24: pad is soaked, cabinet particleboard swells, paint bubbles.',
                    'Days 1 to 2: without drying, hardwood cups and mold can start.',
                ],
            ],
            [
                'h2' => 'Is a burst pipe covered by insurance?',
            ],
            [
                'p' => [
                    'text' => 'Sudden pipe bursts usually are. Damage from a leak that went on for a long time often is not. Your policy decides. The crew records photos and daily moisture readings to back up your claim. Condo owners can also read condo water damage',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 217,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Burst pipe FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How fast do I need to act?',
                    'a' => [
                        'Right away. Water moves into walls within minutes and mold can start in 24 to 72 hours.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can my hardwood be saved?',
                    'a' => [
                        [
                            'text' => 'Often, if drying starts early. Floor mats pull water out before the boards cup. See hardwood floor water damage',
                            'links' => [
                                [
                                    'anchor' => 'hardwood floor water damage',
                                    'href' => '/hardwood-floor-water-damage',
                                    'pos' => 84,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you fix the pipe?',
                    'a' => [
                        'We handle the water damage. A plumber fixes the pipe, and drying starts without waiting for them.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long does cleanup take?',
                    'a' => [
                        'A few hours for extraction, three to five days of drying, then repairs.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How do I stop the next burst?',
                    'a' => [
                        'Swap rubber supply hoses for braided steel, have water pressure checked, look in the crawl space each season and ask a plumber how much galvanized pipe is left.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water still running across the floor? Close the main valve and call (650) 822-6798, and a San Bruno crew is on the way. See the full water damage restoration in San Bruno process.',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 133,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/sewage-backup-cleanup' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Sewage Backup Cleanup in San Bruno, CA',
        'meta' => [
            'title' => 'Sewage Backup Cleanup San Bruno, CA | 24/7 Crew',
            'description' => 'Sewer backup in San Bruno, CA 94066? Sewage removed, rooms disinfected and dried by a crew in full protective gear. Call (650) 822-6798 day or night.',
        ],
        'kicker' => 'SEWAGE BACKUP CLEANUP • SAN BRUNO 94066',
        'quick_answer' => 'Sewage backup cleanup in San Bruno means pumping out the sewage, cutting out the carpet, pad and drywall it touched, disinfecting every surface and drying the structure. The pipe behind most backups here is the private sewer lateral from your house to the street, and in San Bruno that pipe belongs to the owner. Call (650) 822-6798 and a crew in protective gear heads out now.',
        'intro' => [
            'It usually starts at the lowest drain in the house. The ground-floor shower fills with dark water, the garage floor drain gurgles, or the toilet in the in-law unit overflows when someone upstairs runs the washer. In older San Bruno homes the cause is almost always the same: a lateral that is decades old, cracked, and full of roots.',
        ],
        'trust' => [
            'Sewage crews out day and night',
            'Full suits, respirators and containment',
            'Everything removed is photographed and listed',
            'Works alongside your plumber on the lateral',
        ],
        'cta' => 'Sewage in the House? Call (650) 822-6798',
        'schema' => [
            'service_type' => 'Sewage backup cleanup',
            'alt_name' => 'Sewage cleanup service',
            'area_postal' => '94066',
        ],
        'blocks' => [
            [
                'h2' => 'Who is responsible for a sewer backup in San Bruno?',
            ],
            [
                'p' => 'The property owner, when the blockage is in the private lateral. That is the pipe that carries everything from your toilets, sinks and showers out to the city main under the street. Repairs and replacement of that pipe are the owner\'s job. The city handles the public main.',
            ],
            [
                'p' => 'Many homes in San Bruno Park, Rollingwood, Crestmoor and around downtown were built in the 1940s and 1950s. Their laterals are often clay or cast iron, and the joints have had decades to crack, sag and let tree roots in. When the line chokes, sewage has nowhere to go but back up and out of the lowest drain.',
            ],
            [
                'h2' => 'Is it your lateral or the city main?',
            ],
            [
                'ul' => [
                    'Only your home is backing up: the block is most likely in your lateral. Call a plumber to clear it and call us for the cleanup.',
                    'Several neighbors backed up at the same time: the problem may be the public main. Report it to the City of San Bruno public works department, then call us for the cleanup inside your home.',
                    'It only happens in heavy rain: storm water may be getting into the sewer system and overloading it. See the storm section below.',
                ],
            ],
            [
                'h2' => 'San Bruno\'s point-of-sale sewer lateral rule',
            ],
            [
                'p' => [
                    'text' => 'The City of San Bruno requires the private sewer lateral to be inspected, and repaired if it fails, when a home is sold. If you are buying or selling an older house, plan for it early, because a failed lateral can hold up the sale. If a backup happens while the house is on the market, the cleanup records and photos help show what was done. The city\'s Point of Sale Sewer Lateral page has the current rules. Our sewer lateral guide explains it in plain words.',
                    'links' => [
                        [
                            'anchor' => 'sewer lateral guide',
                            'href' => '/resources/san-bruno-sewer-lateral-inspection',
                            'pos' => 413,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Why sewage comes up during storms in Belle Air and near San Bruno Creek',
            ],
            [
                'p' => [
                    'text' => 'In long winter storms, rain gets into old sewer pipes through cracks and loose joints. The system fills faster than it drains. In the low streets of Belle Air, Lomita Park and the blocks near San Bruno Creek, a high tide on top of that can push water back up through floor drains and low toilets. When outside water and sewage come in together, the job is handled as both a flood and a sewage cleanup. See storm and flood damage restoration',
                    'links' => [
                        [
                            'anchor' => 'storm and flood damage restoration',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 406,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Why sewage cleanup is not a mop-and-bleach job',
            ],
            [
                'p' => 'Under the IICRC S500 cleaning standard, sewage is Category 3 water, the most contaminated kind. It can carry E. coli, norovirus, hepatitis A and parasites. That changes the whole job:',
            ],
            [
                'ul' => [
                    'Carpet, pad, drywall and insulation it touched are cut out and bagged',
                    'The work area is sealed off with plastic so clean rooms stay clean',
                    'Crews wear suits, gloves, boots and respirators',
                    'Every hard surface is scrubbed and disinfected',
                    'Drying starts only after the contaminated materials are out',
                ],
            ],
            [
                'p' => 'Children, older adults, pregnant women and anyone with a weak immune system should stay out of the area. If anyone feels sick after contact with sewage, talk to a doctor.',
            ],
            [
                'h2' => 'What to do in the first hour',
            ],
            [
                'ul' => [
                    'Stop running water: no flushing, showers, dishwasher or laundry',
                    'Keep kids and pets out of the area',
                    'Don\'t touch sewage or wet items without gloves and boots',
                    'Turn off power to the room if the panel is dry and easy to reach',
                    'Open windows if you can do it without walking through the water',
                    'Take photos and video before anything is moved',
                    'Call (650) 822-6798',
                ],
            ],
            [
                'h2' => 'How our sewage cleanup works',
            ],
            [
                'ul' => [
                    'Safety check for electrical hazards, then the area is sealed off.',
                    'Standing sewage is pumped out and solids are removed and disposed of properly.',
                    'Carpet, pad, baseboards, insulation and drywall below the contamination line are cut out and bagged.',
                    'Floors, framing and concrete are scrubbed and disinfected.',
                    [
                        'text' => 'Air movers and dehumidifiers dry the structure, with readings every day. See water mitigation and structural drying',
                        'links' => [
                            [
                                'anchor' => 'water mitigation and structural drying',
                                'href' => '/structural-drying',
                                'pos' => 77,
                            ],
                        ],
                    ],
                    'HEPA air scrubbers clean the air and the odor is treated at its source.',
                    'Drywall, trim and flooring go back once the area tests clean and dry.',
                ],
            ],
            [
                'h2' => 'What can be saved after a sewage backup',
            ],
            [
                'ul' => [
                    'Usually saved: metal, glass, ceramic, sealed plastic and solid wood furniture, after cleaning and disinfecting',
                    'Sometimes saved: clothes and fabrics that can go through a hot wash, depending on how long they sat in it',
                    'Usually removed: carpet, pad, mattresses, upholstered furniture, cardboard boxes, drywall and insulation',
                    'Always removed: food, medicine and cosmetics that touched sewage',
                ],
            ],
            [
                'p' => 'Everything removed is listed with photos for your insurance claim.',
            ],
            [
                'h2' => 'Where sewage shows up first in San Bruno homes',
            ],
            [
                'ul' => [
                    'Ground-floor bathrooms and laundry rooms',
                    [
                        'text' => 'Garage floor drains and converted garages. See flooded garage and in-law unit cleanup',
                        'links' => [
                            [
                                'anchor' => 'flooded garage and in-law unit cleanup',
                                'href' => '/garage-in-law-unit-flooding',
                                'pos' => 47,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Crawl spaces under raised homes, where a broken drain line can leak onto the soil for weeks before anyone smells it. See crawl space water damage',
                        'links' => [
                            [
                                'anchor' => 'crawl space water damage',
                                'href' => '/crawl-space-water-damage',
                                'pos' => 121,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Ground-floor units in condo and apartment buildings, where one blocked main can reach several units. See condo water damage',
                        'links' => [
                            [
                                'anchor' => 'condo water damage',
                                'href' => '/condo-water-damage',
                                'pos' => 105,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Restaurant kitchens and restrooms along El Camino Real and San Mateo Avenue. See commercial water damage',
                        'links' => [
                            [
                                'anchor' => 'commercial water damage',
                                'href' => '/commercial-water-damage',
                                'pos' => 81,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'When the smell comes back',
            ],
            [
                'p' => 'A sewage smell weeks after a cleanup means something contaminated was left behind, under flooring, inside a wall or in the crawl space. It can also be a dry drain trap or a bad wax ring letting sewer gas in. Call and have the area checked again. Covering the smell doesn\'t fix it.',
            ],
            [
                'h2' => 'Stopping the next backup',
            ],
            [
                'ul' => [
                    'Have a plumber put a camera down the lateral if you have slow drains or had a backup before',
                    'Ask about a backwater valve, especially in Belle Air, Lomita Park and other low streets',
                    'Know where your sewer cleanout is so a plumber can get in fast',
                    'Don\'t flush wipes, even the ones sold as flushable',
                    'Keep cooking grease out of the kitchen sink',
                    'If you plan to sell, get the lateral inspected before you list',
                ],
            ],
            [
                'h2' => 'Sewage backup FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Who pays for a sewer backup in San Bruno?',
                    'a' => [
                        'If the blockage is in your private lateral, the repair is the owner\'s. If the city main is blocked, report it to the city. Your insurance may cover the cleanup inside the home, depending on your policy.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does homeowners insurance cover sewage backup?',
                    'a' => [
                        'Many policies leave it out unless you added a sewer or water backup endorsement. Check your policy. The cleanup is photographed and logged either way.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I clean up sewage myself?',
                    'a' => [
                        'It isn\'t safe. Sewage carries bacteria and viruses, and porous materials it touched have to be removed, not wiped down.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can carpet be saved after a sewage backup?',
                    'a' => [
                        'No. Carpet and pad that sewage touched are removed and thrown out.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long does sewage cleanup take?',
                    'a' => [
                        'Removal and disinfection usually take one to two days. Drying takes a few more days before repairs start.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does the point-of-sale rule matter if I had a backup?',
                    'a' => [
                        'A backup is often a sign the lateral needs work, and the lateral has to pass inspection when you sell. It is worth having it checked now rather than at the closing.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Sewage coming up a drain in San Bruno right now? Stop the water, keep everyone out of the room and call (650) 822-6798. A crew in full protective gear is on the way. We cover San Bruno 94066 and nearby South San Francisco, Millbrae, Pacifica, Burlingame and Brisbane. For leaks and other water problems, see water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 308,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/crawl-space-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Crawl Space Water Damage Cleanup in San Bruno',
        'meta' => [
            'title' => 'Crawl Space Water Damage San Bruno | Pump and Dry',
            'description' => 'Water under your San Bruno house? Crawl space pumped out, soil and joists dried, mold stopped before it reaches your floors. Call (650) 822-6798.',
        ],
        'kicker' => 'CRAWL SPACE WATER • SAN BRUNO, CA',
        'quick_answer' => 'A flooded crawl space is pumped out, wet insulation and torn vapor barrier are removed, and the soil and floor joists are dried with dehumidifiers, usually over three to seven days. In San Bruno, hillside runoff under raised 1950s homes is the most common cause. Call (650) 822-6798 to get it pumped and dried.',
        'intro' => [
            'Nobody goes under the house to check, so crawl space water can sit for weeks. The first sign is usually a musty smell, a soft spot in the floor or hardwood starting to cup. By then the joists may already be growing mold.',
        ],
        'trust' => [
            'Submersible pumps for deep water',
            'Photos from under the house',
            'Vapor barrier and insulation removal',
            'Daily readings until the joists are dry',
        ],
        'cta' => 'Water Under the House? Call (650) 822-6798',
        'schema' => [
            'service_type' => 'Crawl space water damage cleanup',
        ],
        'blocks' => [
            [
                'h2' => 'Why do crawl spaces flood in Crestmoor and Rollingwood?',
            ],
            [
                'p' => 'These homes sit on hillside lots over bare soil with a concrete perimeter foundation. Storm runoff soaks the slope and flows under the house, where it has nowhere to drain. A broken downspout, clogged foundation drain or leaking pipe makes it worse. Portola Highlands and homes along Skyline Boulevard see the same thing.',
            ],
            [
                'h2' => 'Signs of water under your house',
            ],
            [
                'ul' => [
                    'Musty smell indoors, worse after rain',
                    'Floors that feel soft, bouncy or cold',
                    'Hardwood cupping or gapping',
                    'Foggy windows and damp indoor air',
                    'More spiders, silverfish or other pests',
                    'A sump pump that runs nonstop, or never runs',
                ],
            ],
            [
                'p' => 'A look through the access hatch with a flashlight after heavy rain often shows standing water or wet soil. Don\'t crawl in if you see water near wiring or smell sewage.',
            ],
            [
                'h2' => 'Why it matters',
            ],
            [
                'p' => 'Damp air under the house rises into the rooms above and brings mold spores and odor with it. Joists and sill plates that stay wet start to rot. Hardwood above buckles and carpet holds the smell. Wet crawl spaces also draw termites and rodents.',
            ],
            [
                'h2' => 'How crawl space cleanup works',
            ],
            [
                'ul' => [
                    'Inspection with lights and meters to find the source and measure soil, framing and subfloor.',
                    'Pumping out standing water and removing mud and debris.',
                    'Pulling out wet insulation and torn vapor barrier.',
                    'Drying with dehumidifiers and air movers under the house, with daily readings.',
                    'Treating joists and subfloor to stop mold.',
                    'Advice on keeping water out next time.',
                ],
            ],
            [
                'p' => [
                    'text' => 'If a drain line broke under the house, it is a sewage job with contaminated soil removal. See sewage backup cleanup',
                    'links' => [
                        [
                            'anchor' => 'sewage backup cleanup',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 94,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Why fog makes it worse',
            ],
            [
                'p' => [
                    'text' => 'Vents bring cool marine air under the house in the foggy north and west parts of town, and the soil rarely dries out by itself. A crawl space that took on storm water needs machines, not time. More in the fog and mold guide',
                    'links' => [
                        [
                            'anchor' => 'fog and mold guide',
                            'href' => '/resources/peninsula-fog-mold-prevention',
                            'pos' => 205,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Keeping water out after the dry-out',
            ],
            [
                'ul' => [
                    'Extend downspouts several feet from the foundation',
                    'Clean gutters before the rains',
                    'Grade soil so it slopes away from the house',
                    'Add a perimeter (French) drain on the uphill side',
                    'Install a sump pump with battery backup if it floods often',
                    'Lay a heavy vapor barrier with taped seams',
                ],
            ],
            [
                'h2' => 'Crawl space FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How do I know if my crawl space has water?',
                    'a' => [
                        'A musty smell, soft floors and damp indoor air are the usual clues. Check through the hatch after heavy rain.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can it cause mold upstairs?',
                    'a' => [
                        'Yes. Moist air rises from under the house into floors, walls and furniture.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long does drying take?',
                    'a' => [
                        'Three to seven days, depending on how wet the soil and framing are.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is crawl space water covered by insurance?',
                    'a' => [
                        'Water from a sudden pipe break often is. Runoff and long-term seepage often are not. Check your policy.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Will it show up when I sell?',
                    'a' => [
                        'Yes, inspectors check crawl spaces. Keep the drying records and photos to show buyers it was handled.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Smell something musty after the last storm? Call (650) 822-6798 and a crew will check under your San Bruno home and pump it out. For everything else after a leak, see water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 167,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/storm-flood-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Emergency Flood and Storm Damage Restoration in San Bruno',
        'meta' => [
            'title' => 'Flood Damage Restoration San Bruno | Emergency Help',
            'description' => 'Emergency flooding services in San Bruno, CA 94066. Storm water pumped out, homes cleaned, disinfected and dried. Call (650) 822-6798 day or night.',
        ],
        'kicker' => 'EMERGENCY FLOOD SERVICES • SAN BRUNO, CA',
        'quick_answer' => 'Flood damage restoration in San Bruno starts with pumping out the water. Then mud and soaked materials are removed, every surface is disinfected and the structure is dried. Water from outside counts as Category 3, so carpet, pad and lower drywall usually come out. Call (650) 822-6798 and an emergency flood crew heads out, even in the middle of a storm.',
        'intro' => [
            'Rain coming under the front door, the garage filling up, a floor drain pushing water back into the house. When San Bruno floods, it usually happens at night and in the middle of a long storm. Our flood crews go out in that weather with pumps and protective gear so the water is out before it soaks further into the walls.',
        ],
        'trust' => [
            'Flood crews out during storms, nights included',
            'Pumps for garages, crawl spaces and lower rooms',
            'Full protective gear for contaminated water',
            'Photo and moisture records for your claim',
        ],
        'cta' => 'Flooded Right Now? Call (650) 822-6798',
        'schema' => [
            'service_type' => 'Flood damage restoration',
            'alt_name' => 'Emergency flooding services',
        ],
        'blocks' => [
            [
                'h2' => 'Which parts of San Bruno flood in winter storms?',
            ],
            [
                'p' => 'The risk is highest at both ends of town. Near the Bay, much of the city drains into San Bruno Creek, which empties close to SFO. When heavy rain meets a high tide the creek can\'t drain, and water backs up around Belle Air, 7th Avenue and SR-380. Up the hill, Crestmoor, Rollingwood, Portola Highlands and Pacific Heights shed runoff fast, and homes on the low side of the street get it in garages, in-law units and crawl spaces.',
            ],
            [
                'h2' => 'How storm water gets into San Bruno homes',
            ],
            [
                'ul' => [
                    'Under front doors and garage doors',
                    'Through foundation walls into crawl spaces',
                    'Up floor drains and toilets when the sewer is overloaded',
                    'Through roofs and windows in wind-driven rain',
                    'Into converted garages and in-law units at street level',
                    'From the street into low homes and shops during king tides',
                ],
            ],
            [
                'h2' => 'Why is outside floodwater handled differently?',
            ],
            [
                'p' => 'Street and creek water carries sewage, road oil, chemicals and bacteria. That makes it Category 3 water under the IICRC S500 standard, and the cleanup goes further than pumping and drying:',
            ],
            [
                'ul' => [
                    'Carpet, pad and upholstered items it touched are removed',
                    'Drywall and insulation are cut out above the waterline',
                    'Every surface is cleaned and disinfected',
                    'The crew works in full protective gear',
                    'Drying starts only after the contaminated materials are out',
                ],
            ],
            [
                'h2' => 'Emergency flood cleanup, step by step',
            ],
            [
                'ul' => [
                    'You call (650) 822-6798 and a crew heads out with pumps, protective gear and a generator if the power is out.',
                    'Power to flooded areas is shut off and the crew checks for electrical and structural danger.',
                    'Submersible pumps and truck-mounted units pull the water out of rooms, garages and crawl spaces.',
                    'Mud, silt and debris are shoveled out and hauled away.',
                    'Drywall is cut a foot or more above the waterline. Wet insulation, carpet and pad come out.',
                    'Framing, concrete and hard surfaces are cleaned and disinfected.',
                    [
                        'text' => 'Dehumidifiers and air movers run until readings are normal. See water mitigation and structural drying',
                        'links' => [
                            [
                                'anchor' => 'water mitigation and structural drying',
                                'href' => '/structural-drying',
                                'pos' => 64,
                            ],
                        ],
                    ],
                    'Drywall, insulation, flooring and finishes go back in.',
                ],
            ],
            [
                'h2' => 'Why back-to-back storms cause the worst flooding',
            ],
            [
                'p' => 'Most flooding here happens between November and March during atmospheric river storms. The first storm soaks the hills. By the second or third, the ground can\'t take any more, storm drains are full and the creek is high. That is when homes that stayed dry all season suddenly take on water.',
            ],
            [
                'h2' => 'Flood risk by neighborhood',
            ],
            [
                'p' => 'Belle Air and Lomita Park. Low, flat streets near SFO and the creek. Street water, garage flooding and drain backups at high tide.',
            ],
            [
                'p' => [
                    'text' => 'Downtown and San Bruno Park. Older homes near San Mateo Avenue with old storm drains and sewer laterals. Drain backups in big storms. See sewage backup cleanup',
                    'links' => [
                        [
                            'anchor' => 'sewage backup cleanup',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 138,
                        ],
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Crestmoor, Rollingwood and Portola Highlands. Hillside runoff into garages, in-law units and crawl spaces. See flooded garage and in-law unit cleanup and crawl space water damage',
                    'links' => [
                        [
                            'anchor' => 'flooded garage and in-law unit cleanup',
                            'href' => '/garage-in-law-unit-flooding',
                            'pos' => 111,
                        ],
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 154,
                        ],
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'El Camino Real, Tanforan and Bayhill. Roof leaks and water through storefronts and loading doors. See commercial water damage',
                    'links' => [
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 102,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Storm damage or flood damage: why your insurer cares',
            ],
            [
                'p' => 'A standard homeowners policy usually does not cover outside water rising from a creek or the street. That needs a separate flood policy. Rain coming through a storm-damaged roof, or a sewer backup with the right endorsement, may be covered under the homeowners policy. Your policy decides. The crew records where the water came in, with photos and daily readings, so your adjuster can see it.',
            ],
            [
                'h2' => 'The first 24 hours after the water stops',
            ],
            [
                'ul' => [
                    'Stay out until the water stops rising and the power to wet rooms is off',
                    'Photograph and video everything before it is moved',
                    'Throw out food, medicine and cosmetics that touched floodwater',
                    'Get important papers and photos into a dry room or a freezer bag',
                    'Call for pump-out and drying before mold starts, usually within 24 to 72 hours',
                ],
            ],
            [
                'h2' => 'Before the next storm',
            ],
            [
                'ul' => [
                    'Clear gutters, downspouts and the storm drain in front of your house',
                    'Get sandbags early. The city has handed them out at Fire Station 51 in past seasons, so check the city site for this year\'s spot',
                    'Put garage belongings on shelves',
                    'Test your sump pump and keep a battery backup charged',
                    'Check that crawl space vents and foundation drains are open',
                    'Sign up for San Mateo County emergency alerts',
                ],
            ],
            [
                'p' => [
                    'text' => 'More in the Belle Air storm checklist',
                    'links' => [
                        [
                            'anchor' => 'Belle Air storm checklist',
                            'href' => '/resources/belle-air-storm-flood-checklist',
                            'pos' => 12,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Flood damage FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Do you offer emergency flooding services at night?',
                    'a' => [
                        'Yes. The phone is answered around the clock, and crews go out during storms, nights and weekends included.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How soon should flood cleanup start?',
                    'a' => [
                        'As soon as the water stops rising and it is safe to go in. Mold can start in 24 to 72 hours and bacteria spread the longer floodwater sits.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can my furniture be saved?',
                    'a' => [
                        'Solid wood and metal pieces can often be cleaned and disinfected. Upholstered furniture and mattresses that sat in floodwater usually can\'t.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do I need a separate flood policy?',
                    'a' => [
                        'Outside floodwater is usually excluded from homeowners policies. If you live near San Bruno Creek, ask your agent about flood coverage.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can we stay in the house during cleanup?',
                    'a' => [
                        'If only the garage flooded and the power is safe, many families stay. If living areas took floodwater, it is better to stay elsewhere until it is clean and dry.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'My sewer backed up during the storm. Is that the same job?',
                    'a' => [
                        [
                            'text' => 'It is handled as sewage, with Category 3 cleanup and disinfection. See sewage backup cleanup',
                            'links' => [
                                [
                                    'anchor' => 'sewage backup cleanup',
                                    'href' => '/sewage-backup-cleanup',
                                    'pos' => 71,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Storm still going and water coming in? Call (650) 822-6798 and a San Bruno flood crew will head your way tonight. For leaks and other water problems, see water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 154,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/garage-in-law-unit-flooding' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Flooded Garage and In-Law Unit Cleanup in San Bruno',
        'eyebrow' => 'FLOODED GARAGE CLEANUP • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Flooded Garage Cleanup San Bruno | In-Law Units',
            'description' => 'Garage or in-law unit flooded in San Bruno? Water pumped out, belongings sorted, walls and floors dried and cleaned. Call (650) 822-6798, any hour.',
        ],
        'quick_answer' => 'Downhill homes in San Bruno take street and driveway runoff into the garage first, because it sits lowest and at grade. Cleanup means pumping the water out, sorting belongings, cutting out wet drywall and insulation, disinfecting and drying. Converted garages and in-law units also need the floor and subfloor checked. Call (650) 822-6798.',
        'intro' => [
            'In Crestmoor, Rollingwood and Portola Highlands, a lot of houses have the garage on the low side, and many of those garages are now bedrooms or rentals. One heavy storm can put water across the slab, into the drywall and under the flooring of a unit someone lives in.',
        ],
        'trust' => [
            'Pump-out for garages and ground-level units',
            'Gas appliances and panels checked first',
            'Belongings sorted and listed for your claim',
            'Tenant-ready drying records',
        ],
        'cta' => 'Garage Flooded? Call (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'What gets damaged in a flooded garage?',
            ],
            [
                'ul' => [
                    'Boxes, tools, bikes and stored furniture',
                    'The bottom of the drywall and the insulation behind it',
                    'Water heaters and furnaces sitting on the floor',
                    'Washers and dryers',
                    'Carpet, laminate or vinyl in a converted space',
                ],
            ],
            [
                'h2' => 'How the cleanup works',
            ],
            [
                'ul' => [
                    'Gas, electrical panels and appliances near the water are made safe.',
                    'Standing water is pumped out.',
                    'Belongings are sorted: hard items cleaned, soaked cardboard and fabric listed and removed.',
                    'Drywall and insulation are cut above the waterline.',
                    'Surfaces are cleaned and disinfected, since runoff carries dirt and bacteria.',
                    'Dehumidifiers dry the slab, framing and any subfloor.',
                    'Repairs once readings are normal.',
                ],
            ],
            [
                'h2' => 'In-law units and rentals',
            ],
            [
                'p' => 'A flooded in-law unit has a tenant waiting. Drying logs and photos show when the unit is safe to live in again, and give you and the tenant the same record. Converted garages often have flooring laid straight on the slab, so moisture from below is checked before new flooring goes in.',
            ],
            [
                'h2' => 'Keeping runoff out',
            ],
            [
                'ul' => [
                    'A trench drain where the driveway meets the garage door',
                    'Weatherstripping at the bottom of the door',
                    'Downspouts carried away from the garage',
                    'Shelves, not floor storage',
                    'Sandbags at the door when a storm is forecast',
                ],
            ],
            [
                'h2' => 'Garage flooding FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Is my water heater safe after the garage flooded?',
                    'a' => [
                        'Don\'t relight it if water reached the burner or controls. Have it checked by a plumber or the gas company first.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Will mold grow in the garage?',
                    'a' => [
                        'Yes, on drywall, cardboard and wood that stay damp. Drying and cleaning within a day or two prevents it.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can my tenant stay in the in-law unit?',
                    'a' => [
                        'Not while floors are wet or floodwater was inside. Once readings are normal and repairs are done, the unit can be used again.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is garage flooding covered?',
                    'a' => [
                        'Runoff from outside is often excluded. A burst pipe or water heater failure in the garage is often covered. Check your policy.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water across the garage floor after last night\'s rain? Call (650) 822-6798 and a crew will pump it out today. For storm flooding elsewhere in the house, see storm and flood damage restoration or our main page on water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'storm and flood damage restoration',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 157,
                        ],
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 212,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/roof-leak-ceiling-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Ceiling and Roof Leak Water Damage in San Bruno',
        'eyebrow' => 'CEILING WATER DAMAGE • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Ceiling Water Damage San Bruno | Roof Leak Cleanup',
            'description' => 'Wet, stained or sagging ceiling in San Bruno? Attic insulation removed, ceiling dried and repaired after roof or bathroom leaks. Call (650) 822-6798.',
        ],
        'quick_answer' => 'In San Bruno, most ceiling leaks come from wind-driven rain off the western hills getting past old shingles, flashing and skylights, or from a bathroom above. If the ceiling sags, keep people out of the room and poke a small hole in the lowest point over a bucket. Then call (650) 822-6798 to remove wet insulation and dry the attic and ceiling.',
        'intro' => [
            'A brown ring on the ceiling usually means more water above it than you can see. Attic insulation soaks it up, drywall softens, and plaster in older homes can let go without warning.',
        ],
        'trust' => [
            'Attic and ceiling moisture checks',
            'Wet insulation pulled and replaced',
            'Plaster and drywall ceilings repaired',
            'Emergency tarping arranged after storms',
        ],
        'cta' => 'Ceiling Dripping? Call (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Warning signs',
            ],
            [
                'ul' => [
                    'Brown or yellow rings on the ceiling',
                    'Bubbling paint or a soft spot',
                    'Drips from a light fixture or vent',
                    'A damp, musty attic',
                    'Daylight or wet wood around the chimney or skylight',
                ],
            ],
            [
                'h2' => 'Is a sagging ceiling dangerous?',
            ],
            [
                'p' => 'Yes. Wet drywall is heavy and can fall without warning. Keep people and pets out, turn off lights in that room and don\'t push on the bulge.',
            ],
            [
                'h2' => 'How it is fixed',
            ],
            [
                'ul' => [
                    'Find the source: roof, flashing, skylight, plumbing or a bathroom above.',
                    'Stop more water with a tarp or by shutting off the line.',
                    'Pull wet attic insulation.',
                    'Dry the attic and ceiling with dehumidifiers.',
                    'Cut out drywall that sagged, crumbled or grew mold.',
                    'Treat for mold, then hang, texture and paint.',
                ],
            ],
            [
                'h2' => 'Older plaster ceilings',
            ],
            [
                'p' => 'Many San Bruno homes from the 1940s and 1950s still have plaster ceilings. Plaster holds water longer than drywall and can lose its grip on the lath above. It is checked carefully before anyone decides what stays.',
            ],
            [
                'h2' => 'Ceiling leaks in condos and rentals',
            ],
            [
                'p' => [
                    'text' => 'When the water comes from the unit above, both units are checked and both get a moisture record. See condo water damage',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 101,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Ceiling water damage FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Will the stain go away when it dries?',
                    'a' => [
                        'The stain stays. Once readings are normal it is sealed with stain-blocking primer and repainted.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can the ceiling be dried without replacing it?',
                    'a' => [
                        'Often, if it isn\'t sagging and the water was clean. Sagging or moldy sections are replaced.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you fix the roof?',
                    'a' => [
                        'Emergency tarping is arranged right away. Your roofer does the permanent repair while drying goes ahead.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does insurance cover a roof leak?',
                    'a' => [
                        'Storm damage to the roof is often covered. Leaks from an old, worn roof often aren\'t. Check your policy.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water dripping through the ceiling tonight? Call (650) 822-6798 and a crew will stop the spread and start drying. More on storms in storm and flood damage restoration and on the main water damage restoration in San Bruno page.',
                    'links' => [
                        [
                            'anchor' => 'storm and flood damage restoration',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 132,
                        ],
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 183,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/slab-leak-hidden-leak-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Slab Leak and Hidden Leak Water Damage in San Bruno',
        'meta' => [
            'title' => 'Slab Leak Water Damage San Bruno | Hidden Leak Help',
            'description' => 'Warm floor spots, a high water bill or water you can hear running? Slab and hidden leak water damage dried and repaired in San Bruno. (650) 822-6798.',
        ],
        'quick_answer' => 'Signs of a hidden leak under a San Bruno floor are warm spots, damp or lifting flooring, a running-water sound with every tap closed and a water bill that jumps. Turn off all water and watch the meter for 30 to 60 minutes. If it moves, call a plumber to find the leak and call (650) 822-6798 to dry the slab and floors.',
        'trust' => [
            'Moisture mapping through floors and walls',
            'Slab and subfloor drying',
            'Hardwood saved where possible',
            'Works alongside your plumber',
        ],
        'closing_cta' => [
            'text' => 'Meter still moving with everything turned off? Call (650) 822-6798 and a crew will find out how far the water spread. See water damage restoration in San Bruno.',
            'links' => [
                [
                    'anchor' => 'water damage restoration in San Bruno',
                    'href' => '/',
                    'pos' => 122,
                ],
            ],
        ],
        'blocks' => [
            [
                'p' => 'A warm spot on the floor, a water bill that keeps climbing, a faint sound of running water when every tap is closed. Hidden leaks do their damage quietly. Our slab leak water damage San Bruno crews track down the wet areas, dry floors and walls, and handle repairs once the leak is fixed. Call and a crew is dispatched immediately.',
            ],
            [
                'h2' => 'How can you tell if a San Bruno home has a hidden leak under the floor?',
            ],
            [
                'p' => 'Watch for warm or damp spots on the floor, cracked tile, cupping wood, a musty smell, a meter that spins with every fixture off, or an unexplained jump in your water bill.',
            ],
            [
                'p' => 'Many homes in the flats of San Bruno, including parts of Belle Air, Lomita Park, Mills Park and Huntington Park, sit on concrete slabs with water lines running underneath or through the slab. Over time, those pipes corrode, shift with the soil, or rub against concrete until they leak. Because the water goes into the ground or up into flooring from below, the damage often spreads for weeks before anyone notices.',
            ],
            [
                'h2' => 'Signs of a Hidden Leak Under the Floor',
            ],
            [
                'ul' => [
                    'Warm spots on the floor, which point to a hot water line leak',
                    'Damp carpet or a musty smell with no obvious source',
                    'Cracked tile or grout lines that look darker than the rest',
                    'Hardwood or laminate that cups, buckles or lifts',
                    'Mold or mildew along baseboards',
                    'The sound of running water when nothing is on',
                    'Low water pressure throughout the house',
                    'The water heater running more than usual',
                    'A water bill that rises with no change in use',
                ],
            ],
            [
                'h2' => 'How to Check for a Leak Yourself',
            ],
            [
                'p' => 'This simple test helps confirm whether you have a leak:',
            ],
            [
                'h3' => 'Step 1: Turn Everything Off',
            ],
            [
                'p' => 'Shut off all faucets, toilets, the washing machine, dishwasher and irrigation.',
            ],
            [
                'h3' => 'Step 2: Check the Meter',
            ],
            [
                'p' => 'Find your water meter, usually in a box near the sidewalk, and note the reading or watch the small leak indicator.',
            ],
            [
                'h3' => 'Step 3: Wait',
            ],
            [
                'p' => 'Wait 30 to 60 minutes without using any water.',
            ],
            [
                'h3' => 'Step 4: Check Again',
            ],
            [
                'p' => 'If the reading changed or the leak indicator moved, water is going somewhere, and a hidden leak is likely.',
            ],
            [
                'h2' => 'Leak Detection in San Bruno, CA',
            ],
            [
                'p' => 'Leak detection in San Bruno, CA starts with finding where water is getting into the structure. The crew uses non-invasive tools to map the wet area before anything is opened up:',
            ],
            [
                'ul' => [
                    'Moisture meters to measure wetness in floors, walls and baseboards',
                    'Thermal imaging cameras that show cool or warm spots where water is spreading',
                    'Acoustic listening devices that pick up the sound of water escaping a pipe',
                    'Hygrometers to check humidity in wall cavities and under flooring',
                ],
            ],
            [
                'p' => 'Mapping the wet area first means only the smallest possible section of floor or wall has to be opened.',
            ],
            [
                'h2' => 'What Happens After the Leak Is Found',
            ],
            [
                'h3' => 'Pipe Repair',
            ],
            [
                'p' => 'A plumber repairs the line by spot repair through the slab, rerouting it through walls or ceiling, or repiping the house. The right choice depends on the age of the plumbing and how many leaks there have been.',
            ],
            [
                'h3' => 'Drying the Slab and Floors',
            ],
            [
                'p' => 'Concrete holds water for a long time. Dehumidifiers and air movers dry the slab, and flooring is lifted where needed to let it dry.',
            ],
            [
                'h3' => 'Wall and Baseboard Drying',
            ],
            [
                'p' => 'Water from slab leaks wicks up into drywall and baseboards. These are dried or replaced depending on how wet they are.',
            ],
            [
                'h3' => 'Mold Prevention',
            ],
            [
                'p' => 'Areas that stayed wet for weeks are checked for mold and treated.',
            ],
            [
                'h3' => 'Flooring Repairs',
            ],
            [
                'p' => 'Once dry, damaged flooring is replaced or refinished.',
            ],
            [
                'h2' => 'Hidden Leaks Inside Walls and Ceilings',
            ],
            [
                'p' => 'Hidden leaks are not always under the slab. Pipes inside walls, behind showers, under sinks and above ceilings can drip for months. Common spots in San Bruno homes:',
            ],
            [
                'ul' => [
                    'Behind showers and tubs with old valves',
                    'Under kitchen and bathroom sinks',
                    'Behind washing machines',
                    'Around toilets with failing wax rings',
                    'In walls shared with a bathroom in condos and townhomes',
                ],
            ],
            [
                'h2' => 'Galvanized and Copper Pipes in San Bruno Homes',
            ],
            [
                'p' => [
                    'text' => 'Homes built in the 1940s and 1950s often still have galvanized steel water lines, which rust from the inside. Homes from the 1960s and later often have copper, which can develop pinhole leaks. If your home has had more than one leak, it may be worth asking a plumber about repiping. See burst pipe water damage.',
                    'links' => [
                        [
                            'anchor' => 'burst pipe water damage',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 311,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Hidden Leaks and Hardwood Floors',
            ],
            [
                'p' => [
                    'text' => 'A slow leak under hardwood can ruin a floor that has lasted 70 years. Caught early, floors can often be dried in place with specialized mats. See hardwood floor water damage.',
                    'links' => [
                        [
                            'anchor' => 'hardwood floor water damage',
                            'href' => '/hardwood-floor-water-damage',
                            'pos' => 174,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Slab Leak FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Does homeowners insurance cover slab leaks?',
                    'a' => [
                        'Many policies cover the water damage from a sudden slab leak, and some cover the cost of accessing the pipe. The pipe repair itself is often excluded. Check your policy.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can a leak be found without breaking floors?',
                    'a' => [
                        'Yes. Thermal imaging, moisture meters and acoustic tools usually narrow it down to a small area before anything is opened.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long does a slab take to dry?',
                    'a' => [
                        'Concrete dries slowly. Depending on how long the leak ran, it can take several days to a week or more with dehumidifiers.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is a hidden leak an emergency?',
                    'a' => [
                        'If it is causing active water damage, yes. The longer it runs, the more flooring, walls and framing are affected, and the higher the mold risk.',
                    ],
                ],
            ],
            [
                'h2' => 'Slab Leak Repair Options Compared',
            ],
            [
                'p' => 'Once a leak under the slab is found, a plumber usually recommends one of three approaches. Each has trade-offs.',
            ],
            [
                'h3' => 'Spot Repair',
            ],
            [
                'p' => 'The plumber opens the floor directly above the leak, repairs the pipe and patches the concrete. It is the most direct fix, but it means cutting into flooring, and older pipes may leak again in another spot.',
            ],
            [
                'h3' => 'Reroute',
            ],
            [
                'p' => 'The plumber abandons the leaking line under the slab and runs a new line through walls, the attic or the crawl space. It avoids breaking the slab and often makes future repairs easier.',
            ],
            [
                'h3' => 'Repipe',
            ],
            [
                'p' => 'If several leaks have happened or the pipes are old galvanized, replacing the entire water supply system may be the most lasting fix. It removes the source of future leaks.',
            ],
            [
                'p' => 'Whichever option you choose, the water damage around the leak still needs to be dried, and damaged flooring and drywall repaired.',
            ],
            [
                'h2' => 'Hidden Leaks in Condos and Townhomes',
            ],
            [
                'p' => [
                    'text' => 'In condos and townhomes, a hidden leak in your unit can affect the unit below or next door, and a leak in a neighbor\'s unit can show up in yours. Shared walls with bathrooms and kitchens are common trouble spots. If you see a stain or smell mustiness on a shared wall, let your HOA or property manager know so both units can be checked. See condo water damage.',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 360,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'How Long Can a Hidden Leak Go Unnoticed?',
            ],
            [
                'p' => 'Longer than most people think. A slow leak under a slab or inside a wall can drip for weeks or months before showing visible signs. During that time it can soak insulation, rot framing and grow mold. That is why watching your water bill and checking the meter once in a while are two of the simplest ways to catch a hidden leak early.',
            ],
            [
                'h2' => 'Hidden Leaks and Your Water Bill',
            ],
            [
                'p' => 'San Bruno residents get water service from the city, so your bill is one of the best early warnings of a hidden leak. Compare your recent bills to the same months last year. A steady rise with no change in household use, new appliances or irrigation is worth investigating. Running a quick meter test with everything turned off takes less than an hour and can confirm whether water is leaking somewhere you cannot see.',
            ],
            [
                'h2' => 'Irrigation and Outdoor Leaks',
            ],
            [
                'p' => 'Not every hidden leak is inside the house. Broken irrigation lines, leaking hose bibs and a damaged main line between the meter and the house can also waste water. Outdoor leaks can soften soil near the foundation and send water into crawl spaces and under slabs.',
            ],
            [
                'h2' => 'What to Expect During a Slab Leak Visit',
            ],
            [
                'p' => 'The crew starts by asking about your water bill, any warm or damp spots, and when you first noticed a problem. Then they check moisture in floors and walls, scan with a thermal camera, and mark the wet area. You get photos and a clear explanation of what was found, what needs drying, and which areas may need flooring lifted. Once your plumber repairs the line, drying and repairs can begin.',
            ],
            [
                'h2' => 'Call About Slab Leak Water Damage in San Bruno',
            ],
            [
                'p' => 'For fast help with slab leak water damage in San Bruno and hidden leak drying across 94066, call (650) 822-6798. A crew is dispatched immediately.',
            ],
        ],
        'eyebrow' => 'SLAB LEAK WATER DAMAGE • SAN BRUNO, CALIFORNIA',
    ],
    '/water-heater-appliance-leak' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Water Heater and Appliance Leak Cleanup in San Bruno',
        'eyebrow' => 'WATER HEATER LEAK CLEANUP • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Water Heater Leak Cleanup San Bruno | Appliance Leaks',
            'description' => 'Water heater, washer, dishwasher or fridge line leak in San Bruno? Water extracted, cabinets and floors dried, repairs done. Call (650) 822-6798.',
        ],
        'quick_answer' => 'If a water heater is leaking, close the cold-water valve on top, switch the gas to pilot or turn off the breaker for an electric unit, and keep clear of hot water. Then call (650) 822-6798. The crew extracts the water and dries the floor, cabinets and walls before the slow damage underneath turns into mold.',
        'intro' => [
            'A water heater lets go in the garage, a washer hose splits on the second floor, or a fridge line drips behind the cabinet for weeks. Appliance leaks look small on top and are often much bigger underneath.',
        ],
        'trust' => [
            'Under-cabinet and subfloor drying',
            'Moisture mapping behind appliances',
            'Garage and upstairs laundry leaks',
            'Records for your claim',
        ],
        'cta' => 'Appliance Leaking? Call (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Common leak sources in San Bruno homes',
            ],
            [
                'ul' => [
                    'Water heaters in garages, closets and hallways',
                    'Washing machine hoses, especially old rubber ones',
                    'Dishwasher supply lines and door seals',
                    'Refrigerator and ice maker lines',
                    'AC and furnace condensate lines',
                ],
            ],
            [
                'h2' => 'Why slow leaks do more damage',
            ],
            [
                'p' => 'A dishwasher or fridge line that drips for weeks soaks the subfloor and cabinet base without showing on the floor. By the time the floor lifts or smells musty, mold has often started.',
            ],
            [
                'h2' => 'How it is cleaned up',
            ],
            [
                'ul' => [
                    'Extraction of standing water.',
                    'Moisture mapping under cabinets, appliances and flooring.',
                    'Cabinet drying through small holes in the toe kick.',
                    'Flooring lifted where needed so the subfloor can dry.',
                    'Walls dried and treated.',
                    'Repairs once readings are normal.',
                ],
            ],
            [
                'h2' => 'Preventing the next one',
            ],
            [
                'ul' => [
                    'Replace rubber hoses with braided steel',
                    'Put a drain pan under water heaters and washers',
                    'Install leak sensors and an automatic shutoff valve',
                    'Have the water heater checked as it ages',
                ],
            ],
            [
                'h2' => 'Appliance leak FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Can cabinets be saved?',
                    'a' => [
                        'Often, if they are plywood and dried quickly. Swollen particleboard usually has to be replaced.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is a water heater leak covered by insurance?',
                    'a' => [
                        'Sudden failures often are. The tank itself usually isn\'t, only the water damage.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Should I pull out the fridge or dishwasher myself?',
                    'a' => [
                        'Turn off the water and power first. The crew can move them safely to dry underneath.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long does drying take?',
                    'a' => [
                        'Three to five days for most kitchens and laundry rooms.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water heater or washer just flooded the floor? Call (650) 822-6798 to get it out before it reaches the subfloor. See also slab and hidden leaks and water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'slab and hidden leaks',
                            'href' => '/slab-leak-hidden-leak-water-damage',
                            'pos' => 122,
                        ],
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 148,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/mold-remediation' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Professional Mold Remediation in San Bruno, CA',
        'meta' => [
            'title' => 'Mold Remediation San Bruno, CA | After Water Damage',
            'description' => 'Mold remediation in San Bruno, CA 94066. Mold contained, removed and the moisture fixed, with HEPA air cleaning. Call (650) 822-6798 to book.',
        ],
        'quick_answer' => 'Mold remediation means closing off the moldy area, cleaning the air with HEPA scrubbers, removing moldy drywall and insulation, treating the framing and fixing the moisture that caused it. In San Bruno\'s fog belt, mold often follows a leak or flooded crawl space within a few days. Call (650) 822-6798.',
        'trust' => [
            'Containment so spores don\'t spread',
            'HEPA air scrubbers during the work',
            'The leak or damp source fixed, not just the mold',
            'Photos before and after',
        ],
        'closing_cta' => [
            'text' => 'Seeing spots on the walls or smelling must after a leak? Call (650) 822-6798 and a crew will look at it and plan the removal. See water damage restoration in San Bruno.',
            'links' => [
                [
                    'anchor' => 'water damage restoration in San Bruno',
                    'href' => '/',
                    'pos' => 130,
                ],
            ],
        ],
        'blocks' => [
            [
                'p' => 'A musty smell in a closet, black spots on a bathroom ceiling, fuzzy growth on the underside of floor joists. In San Bruno\'s damp, foggy climate, mold grows fast after any leak. Our mold remediation San Bruno crews contain the area, remove the growth, fix the moisture problem and dry everything out. Call now and a crew is dispatched immediately.',
            ],
            [
                'h2' => 'Why is mold common in San Bruno\'s foggier northern and western neighborhoods?',
            ],
            [
                'p' => 'The marine layer keeps indoor and outdoor humidity high for much of the year. Walls, closets and crawl spaces stay damp, so even small leaks grow mold quickly.',
            ],
            [
                'p' => 'The northern and western parts of San Bruno, including Crestmoor, Rollingwood, Portola Highlands and Pacific Heights, sit in the path of fog rolling in from the Pacific. Cool, damp air settles into homes, especially in closets on exterior walls, bathrooms without strong fans, and crawl spaces under raised floors. Add a leak, a flood or a storm, and mold has everything it needs: moisture, organic material and time.',
            ],
            [
                'h2' => 'Signs You May Need Mold Removal in San Bruno, CA',
            ],
            [
                'p' => 'Call about mold removal in San Bruno, CA if you notice:',
            ],
            [
                'ul' => [
                    'A persistent musty or earthy smell',
                    'Black, green, gray or white spots on walls, ceilings or wood',
                    'Peeling paint or bubbling drywall',
                    'Mold on window frames or sills that keeps coming back',
                    'Damp, cold walls in closets or behind furniture',
                    'Allergy-like symptoms that improve when you leave the house',
                    'Recent water damage that was not fully dried',
                ],
            ],
            [
                'h2' => 'Mold After Water Damage',
            ],
            [
                'p' => [
                    'text' => 'Mold after water damage is the most common reason for remediation. Mold can begin growing on wet drywall, wood and carpet within 24 to 72 hours. If a leak, flood or sewage backup was not dried properly, mold may be growing inside walls or under floors even if you cannot see it. This is why every water damage job includes moisture readings until materials are fully dry. See water mitigation and structural drying.',
                    'links' => [
                        [
                            'anchor' => 'water mitigation and structural drying',
                            'href' => '/structural-drying',
                            'pos' => 376,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Our Mold Remediation Process',
            ],
            [
                'h3' => '1. Inspection',
            ],
            [
                'p' => 'The crew looks for visible mold, measures moisture in walls, floors and framing, and finds the water source feeding the growth.',
            ],
            [
                'h3' => '2. Containment',
            ],
            [
                'p' => 'Plastic sheeting and negative air pressure seal off the affected area so spores do not spread to the rest of the home.',
            ],
            [
                'h3' => '3. Air Filtration',
            ],
            [
                'p' => 'HEPA air scrubbers clean the air during the work.',
            ],
            [
                'h3' => '4. Removal',
            ],
            [
                'p' => 'Mold-damaged drywall, insulation, carpet and other porous materials are removed and bagged. Framing and hard surfaces are cleaned.',
            ],
            [
                'h3' => '5. Cleaning and Treatment',
            ],
            [
                'p' => 'Surfaces are HEPA vacuumed, cleaned and treated with antimicrobial products.',
            ],
            [
                'h3' => '6. Drying',
            ],
            [
                'p' => 'Dehumidifiers dry the area to normal moisture levels so mold does not return.',
            ],
            [
                'h3' => '7. Repairs',
            ],
            [
                'p' => 'Drywall, insulation and finishes are replaced.',
            ],
            [
                'h2' => 'Where Mold Grows in San Bruno Homes',
            ],
            [
                'h3' => 'Crawl Spaces',
            ],
            [
                'p' => [
                    'text' => 'Wet soil and damp air under raised homes lead to mold on joists and subfloor. See crawl space water damage.',
                    'links' => [
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 107,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Bathrooms',
            ],
            [
                'p' => 'Showers without good ventilation, leaking tub surrounds and toilet seals create constant moisture.',
            ],
            [
                'h3' => 'Closets on Exterior Walls',
            ],
            [
                'p' => 'Cold walls plus stored clothing and boxes trap humid air. Mold often shows up behind hanging clothes.',
            ],
            [
                'h3' => 'Attics',
            ],
            [
                'p' => 'Roof leaks and bath fans venting into the attic leave insulation and sheathing damp.',
            ],
            [
                'h3' => 'Garages',
            ],
            [
                'p' => 'Flooded garages that dry slowly grow mold on drywall, cardboard and wood.',
            ],
            [
                'h3' => 'Behind Appliances and Under Sinks',
            ],
            [
                'p' => 'Slow leaks under sinks, dishwashers and refrigerators feed hidden mold.',
            ],
            [
                'h2' => 'Mold Remediation vs Mold Removal',
            ],
            [
                'p' => 'The terms are often used the same way, but there is a difference. Removal means taking out the visible growth. Remediation means containing the area, removing the growth, cleaning surrounding surfaces, and fixing the moisture problem so the mold does not come back. Without fixing the moisture, mold returns.',
            ],
            [
                'h2' => 'Is Mold Dangerous?',
            ],
            [
                'p' => 'Mold can trigger allergies, asthma and respiratory irritation, especially in children, older adults and people with weak immune systems. Some molds produce compounds that can cause stronger reactions. If someone in your home has health concerns, talk to a doctor. Either way, mold should be removed rather than painted over.',
            ],
            [
                'h2' => 'Why Bleach Is Not Enough',
            ],
            [
                'p' => 'Bleach may lighten mold on hard, non-porous surfaces, but it does not reach roots inside drywall, wood or grout. It can also add moisture that helps mold grow back. Porous materials with mold growth usually need to be removed and replaced.',
            ],
            [
                'h2' => 'Preventing Mold in a Foggy Climate',
            ],
            [
                'ul' => [
                    'Run bathroom fans during and 30 minutes after showers',
                    'Use a dehumidifier in closets, basements and rooms that feel damp',
                    'Keep indoor humidity between 30 and 50 percent',
                    'Leave space between furniture and exterior walls',
                    'Fix leaks right away and dry wet areas within 24 hours',
                    'Check the crawl space after heavy rain',
                ],
            ],
            [
                'p' => [
                    'text' => 'More tips are in the fog and mold prevention guide.',
                    'links' => [
                        [
                            'anchor' => 'fog and mold prevention guide',
                            'href' => '/resources/peninsula-fog-mold-prevention',
                            'pos' => 51,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Mold Testing: When It Helps',
            ],
            [
                'p' => 'If you can see mold, testing usually is not needed to start remediation; visible growth should be removed either way. Testing can help when:',
            ],
            [
                'ul' => [
                    'You smell mold but cannot find it',
                    'You want to confirm an area is clear after remediation',
                    'Someone in the home has health concerns and a doctor has asked about exposure',
                    'A buyer, seller or landlord needs documentation',
                ],
            ],
            [
                'p' => 'Air samples compare indoor spore levels to outdoor levels. Surface samples identify what is growing on a specific spot. Testing is a tool, not a fix; the fix is always removing the growth and controlling moisture.',
            ],
            [
                'h2' => 'Mold in Rentals: What Tenants and Landlords Should Know',
            ],
            [
                'p' => 'In rental homes and apartments across San Bruno, mold usually comes from leaks, poor ventilation or both. Tenants should report leaks, water stains and mold to the landlord or property manager in writing as soon as they notice them, with photos. Landlords should fix the moisture source and have mold removed properly, not just painted over. Clear records of the cleanup protect everyone and make it easier to show the unit was restored to a healthy condition.',
            ],
            [
                'h2' => 'Common Places Mold Hides After a Leak',
            ],
            [
                'p' => 'After water damage, mold often grows where nobody looks:',
            ],
            [
                'ul' => [
                    'Behind baseboards and under the bottom edge of drywall',
                    'Under carpet pad and on the tack strip',
                    'Inside sink cabinets on the back wall',
                    'On the underside of subfloor in crawl spaces',
                    'Inside wall cavities behind showers and tubs',
                    'Above ceiling drywall below a bathroom',
                ],
            ],
            [
                'p' => 'Moisture meters and thermal cameras help find these spots without tearing everything open.',
            ],
            [
                'h2' => 'Mold After Floods and Sewage Backups',
            ],
            [
                'p' => 'Mold that grows after floodwater or sewage is handled more carefully because the water was contaminated to begin with. Porous materials are removed, surfaces are disinfected as well as cleaned, and containment is stricter. If your home had a flood or backup and you now see or smell mold, mention it when you call so the crew arrives prepared.',
            ],
            [
                'h2' => 'How Long After Remediation Can You Use the Room?',
            ],
            [
                'p' => 'Once mold is removed, surfaces are cleaned and the area is dry, the room can usually be used again right away, even before cosmetic repairs are finished. Larger jobs may need air quality checks before containment comes down. The crew explains when each area is ready.',
            ],
            [
                'h2' => 'Mold on Window Sills and Frames',
            ],
            [
                'p' => 'Window sill mold is one of the most common complaints in foggy San Bruno neighborhoods. Condensation runs down the glass every morning and soaks the sill and frame. Small surface spots can be cleaned with soap and water and dried well. Wiping condensation each morning, keeping blinds open for airflow, and running a dehumidifier in the room help stop it from coming back. If the wood under the paint is soft or the mold returns quickly, the sill may have hidden damage that needs attention.',
            ],
            [
                'h2' => 'Mold Remediation FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How long does mold remediation take?',
                    'a' => [
                        'Small areas often take one to two days. Larger jobs with drying and repairs can take a week or more.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I stay home during mold remediation?',
                    'a' => [
                        'Often yes, because the work area is contained. For large jobs or sensitive family members, staying elsewhere may be better.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Will mold come back?',
                    'a' => [
                        'Not if the moisture source is fixed and the area is dried properly. Mold needs moisture to grow, so the long-term answer is controlling water: repairing leaks quickly, improving ventilation in bathrooms and closets, keeping crawl spaces dry, and running a dehumidifier in rooms that stay damp. In foggy San Bruno neighborhoods, a simple humidity monitor helps you spot rising moisture before mold has a chance to return.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does insurance cover mold?',
                    'a' => [
                        'Mold from a sudden covered water loss is sometimes covered. Mold from long-term leaks or humidity is often excluded. Check your policy.',
                    ],
                ],
            ],
        ],
        'eyebrow' => 'MOLD REMEDIATION • SAN BRUNO, CALIFORNIA',
    ],
    '/condo-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Condo Water Damage Restoration in San Bruno',
        'eyebrow' => 'CONDO WATER DAMAGE • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Condo Water Damage Restoration San Bruno | 24/7',
            'description' => 'Condo water damage restoration in San Bruno, CA. Unit-to-unit leaks traced, every affected unit dried, records for owners and the HOA. Call (650) 822-6798.',
        ],
        'quick_answer' => 'Who pays when water comes from the condo above depends on where the leak started and your HOA\'s rules. A pipe inside a unit is usually that owner\'s responsibility, while common pipes are usually the HOA\'s. What everyone needs is a clear record of the source and every affected unit. Call (650) 822-6798 and the crew checks the units above, below and beside.',
        'intro' => [
            'In Shelter Creek and other San Bruno buildings, water rarely stays in one unit. It runs down through ceilings, along joists and into the walls next door. Fast tracing keeps a one-unit leak from becoming a three-unit job.',
        ],
        'trust' => [
            'Every affected unit checked',
            'One record shared with owners, tenants and the HOA',
            'Ceiling and wall drying between floors',
            'Renters and landlords both covered',
        ],
        'cta' => 'Leak From Upstairs? Call (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Common sources',
            ],
            [
                'ul' => [
                    'Washers, dishwashers and toilets in the unit above',
                    'Water heater closets leaking into hallways',
                    'Shower pans and tub drains',
                    'Pipes in shared walls and ceilings',
                    'Sprinkler lines in common areas',
                ],
            ],
            [
                'h2' => 'How condo water damage is handled',
            ],
            [
                'ul' => [
                    'Find the source and stop it.',
                    'Check units above, below and beside for hidden moisture.',
                    'Extract and dry each unit.',
                    'Record source, affected areas, daily readings and removed materials.',
                    'Repair ceilings, walls and floors once dry.',
                ],
            ],
            [
                'h2' => 'What to do right now',
            ],
            [
                'ul' => [
                    'Tell the neighbor above and the building manager',
                    'Put a bucket under drips and move valuables',
                    'Turn off lights if water is near fixtures',
                    'Photograph your ceiling, walls and belongings',
                ],
            ],
            [
                'h2' => 'For renters and landlords',
            ],
            [
                'p' => 'Tenants should tell the landlord right away and take photos. Renter\'s insurance usually covers the tenant\'s belongings, and the owner\'s policy covers the building. The same drying record goes to both.',
            ],
            [
                'h2' => 'Condo FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Who pays for damage from the unit above?',
                    'a' => [
                        'It depends on the source and your HOA documents. The record shows where the water came from.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with HOAs and property managers?',
                    'a' => [
                        'Yes. Everyone gets the same photos and readings.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'What if no one is home in the unit above?',
                    'a' => [
                        'Call the building manager or HOA to get access and shut off the water.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I stay in my unit during drying?',
                    'a' => [
                        'Usually, yes. Drying areas are closed off with plastic.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water coming through your condo ceiling? Call (650) 822-6798 and the crew will check your unit and the one above it. See ceiling water damage and water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'ceiling water damage',
                            'href' => '/roof-leak-ceiling-water-damage',
                            'pos' => 121,
                        ],
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 146,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/commercial-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Commercial Water Damage Restoration in San Bruno',
        'eyebrow' => 'COMMERCIAL WATER DAMAGE • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Commercial Water Damage San Bruno | After-Hours Crews',
            'description' => 'Commercial water damage restoration in San Bruno for shops, restaurants, offices and hotels. Drying in sections so you stay open. Call (650) 822-6798.',
        ],
        'quick_answer' => 'Most San Bruno businesses can stay partly open after a water loss. The wet area is closed off with plastic, drying runs in sections and loud work is done overnight or on weekends. Daily moisture logs and equipment records go to your adjuster. Call (650) 822-6798 to get a crew in tonight.',
        'intro' => [
            'A sprinkler line breaks above the sales floor, a dishwasher floods the kitchen during dinner, or a winter storm comes in under the storefront. For a business, the floor is only part of the damage. The rest is closed doors.',
        ],
        'trust' => [
            'After-hours and weekend work',
            'Drying in sections to keep you open',
            'Equipment logs for the adjuster',
            'Kitchens cleaned for health inspection',
        ],
        'cta' => 'Business Flooded? Call (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Businesses we work with',
            ],
            [
                'ul' => [
                    'Shops on San Mateo Avenue and downtown',
                    'Restaurants on El Camino Real and San Bruno Avenue',
                    'Offices at Bayhill',
                    'Stores near Tanforan and the BART station',
                    'Hotels and airport businesses near SFO',
                    'Medical and dental offices',
                    'Warehouses and apartment buildings',
                ],
            ],
            [
                'h2' => 'Common causes',
            ],
            [
                'ul' => [
                    'Fire sprinkler breaks',
                    'Burst pipes in ceilings and walls',
                    'Roof leaks in winter storms',
                    'Kitchen floor drains, dishwashers and ice machines',
                    'Restroom overflows and sewer backups',
                    'HVAC condensate leaks above drop ceilings',
                ],
            ],
            [
                'h2' => 'Restaurants',
            ],
            [
                'p' => [
                    'text' => 'Kitchens have floor drains that back up, ice machines that leak and grease that makes cleanup harder. They are cleaned, sanitized and dried so you can pass inspection and reopen. Sewage in a kitchen is handled as Category 3. See sewage backup cleanup',
                    'links' => [
                        [
                            'anchor' => 'sewage backup cleanup',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 229,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'How the job runs',
            ],
            [
                'ul' => [
                    'Source stopped and safety checked.',
                    'A plan for which areas close and which stay open.',
                    'Truck-mounted extraction.',
                    'Commercial dehumidifiers with daily readings.',
                    'Photos, moisture logs and equipment records.',
                    'Ceiling tiles, drywall and flooring repaired.',
                ],
            ],
            [
                'h2' => 'Commercial FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Can the work happen after hours?',
                    'a' => [
                        'Yes. Extraction, removal and repairs can run overnight and on weekends.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with property managers?',
                    'a' => [
                        'Yes. Owners, tenants and managers get the same records.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How long will we be affected?',
                    'a' => [
                        'Small losses take a few days. Larger ones take longer, but sectioned drying usually keeps part of the space open.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does insurance cover lost income?',
                    'a' => [
                        'Business interruption coverage may. Check your commercial policy.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water in your store, kitchen or office? Call (650) 822-6798 and a commercial crew will plan around your hours. See also water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 120,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/hardwood-floor-water-damage' => [
        'type' => 'service',
        'kind' => 'service',
        'h1' => 'Hardwood Floor Water Damage Drying in San Bruno',
        'eyebrow' => 'HARDWOOD FLOOR WATER DAMAGE • SAN BRUNO, CALIFORNIA',
        'meta' => [
            'title' => 'Hardwood Floor Water Damage San Bruno | Dry in Place',
            'description' => 'Wet hardwood in San Bruno? Floor drying mats pull water out of oak boards before they cup or buckle. Call (650) 822-6798 to save your floor.',
        ],
        'quick_answer' => 'Wet hardwood can often be saved if drying starts within a day or two. Floor drying mats pull water up through the boards, dehumidifiers dry the room and the subfloor is checked from below. Don\'t sand or refinish until readings are normal, which can take one to three weeks. Call (650) 822-6798.',
        'intro' => [
            'Many post-war San Bruno homes still have their original solid oak strip floors. They are worth saving, and with the right drying many of them can be.',
        ],
        'trust' => [
            'Floor mat drying systems',
            'Subfloor drying from the crawl space',
            'Daily readings until boards are dry',
            'Solid oak, engineered and plank floors',
        ],
        'cta' => 'Save Your Floor: (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Signs of water in hardwood',
            ],
            [
                'ul' => [
                    'Boards cupping, with edges higher than the middle',
                    'Crowning, with the middle higher',
                    'Dark stains or gray spots',
                    'Gaps or lifting boards',
                    'A musty smell from below',
                ],
            ],
            [
                'h2' => 'How the drying works',
            ],
            [
                'p' => 'Floor mats seal to the surface and pull water up through the wood. Dehumidifiers keep the room air dry. In raised homes, the subfloor is also dried from the crawl space. Readings are taken every day.',
            ],
            [
                'h2' => 'What can be saved',
            ],
            [
                'ul' => [
                    'Usually saved: solid oak caught early with clean water',
                    'Sometimes saved: engineered hardwood, depending on the core',
                    'Usually replaced: laminate, and any floor soaked by sewage or floodwater',
                ],
            ],
            [
                'h2' => 'Don\'t sand too soon',
            ],
            [
                'p' => 'Boards often flatten as they dry. Sanding a floor that is still wet leaves it crowned later. Wait until readings match the rest of the house.',
            ],
            [
                'h2' => 'Hardwood FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How long does hardwood take to dry?',
                    'a' => [
                        'Usually one to three weeks, depending on how wet it got and the subfloor.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Will the floor go back to flat?',
                    'a' => [
                        'Often, if drying starts early. Some floors need a light sand and refinish after.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can you match boards that have to be replaced?',
                    'a' => [
                        'Matching species and width is usually possible for oak strip floors.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is it worse over a crawl space or a slab?',
                    'a' => [
                        'Over a crawl space, moisture can come from below too, so the crawl space is dried as well.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Oak floor wet after a leak? Call (650) 822-6798 so drying starts before the boards cup. See also crawl space water damage and water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 97,
                        ],
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 126,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/south-san-francisco-ca' => [
        'type' => 'area',
        'kind' => 'area',
        'h1' => 'Water Damage Restoration in South San Francisco, CA 94080',
        'eyebrow' => 'WATER DAMAGE RESTORATION • SOUTH SAN FRANCISCO, CALIFORNIA',
        'meta' => [
            'title' => 'Water Damage Restoration South San Francisco | 24/7',
            'description' => 'Water damage restoration in South San Francisco, CA 94080. Burst pipes, Colma Creek flooding, sewer backups and mold. Call (650) 822-6798 any hour.',
        ],
        'quick_answer' => 'Most water damage in South San Francisco comes from aging pipes in post-war homes, sewer lateral backups, runoff on hillside streets and flooding near Colma Creek. Restoration means extracting the water, drying walls and floors to normal readings, and repairing what was removed. Call (650) 822-6798.',
        'intro' => [
            'A burst pipe in Westborough, storm water in a Sunshine Gardens garage, a sewer backup in an older house near Grand Avenue, or a sprinkler break in a lab east of 101. Our crews work all of 94080 from San Bruno, just to the south.',
        ],
        'trust' => [
            'Homes, condos and biotech offices',
            'Colma Creek storm response',
            'Sewer lateral backups cleaned and disinfected',
            'Records for owners, tenants and adjusters',
        ],
        'cta' => 'Help in South SF: (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'Neighborhoods and their water problems',
            ],
            [
                'ul' => [
                    'Westborough and Serra Highlands: hillside runoff and crawl spaces',
                    'Sunshine Gardens, Buri Buri and Winston Manor: original galvanized pipes and garage flooding',
                    'Downtown and Grand Avenue: old sewer laterals and drain backups',
                    'Paradise Valley and Sign Hill: steep-street runoff',
                    'Avalon Park and Country Club Park: slab and hidden leaks',
                    'Near Colma Creek: street and creek flooding in big storms',
                    'East of 101: offices, labs and warehouses',
                ],
            ],
            [
                'h2' => 'Services in South San Francisco',
            ],
            [
                'p' => [
                    'text' => 'Emergency water extraction , structural drying , burst pipes , sewage backups , storm flooding , crawl spaces , mold remediation and commercial water damage',
                    'links' => [
                        [
                            'anchor' => 'Emergency water extraction',
                            'href' => '/emergency-water-extraction',
                            'pos' => 0,
                        ],
                        [
                            'anchor' => 'structural drying',
                            'href' => '/structural-drying',
                            'pos' => 29,
                        ],
                        [
                            'anchor' => 'burst pipes',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 49,
                        ],
                        [
                            'anchor' => 'sewage backups',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 63,
                        ],
                        [
                            'anchor' => 'storm flooding',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 80,
                        ],
                        [
                            'anchor' => 'crawl spaces',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 97,
                        ],
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 112,
                        ],
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 133,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'First hour after water gets in',
            ],
            [
                'ul' => [
                    'Shut the main valve if a pipe or fixture is the source',
                    'Turn off power to wet rooms if the panel is dry',
                    'Move valuables and photograph everything',
                    'Keep kids and pets away from sewage or floodwater',
                    'Call (650) 822-6798',
                ],
            ],
            [
                'h2' => 'South San Francisco FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Do you cover all of 94080?',
                    'a' => [
                        'Yes, from Westborough to the business parks east of 101.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does Colma Creek flooding count as flood damage?',
                    'a' => [
                        'Yes. Creek and street water is Category 3, so it is cleaned and disinfected, and it usually needs flood coverage.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can you work in labs and offices after hours?',
                    'a' => [
                        'Yes. Work is planned around your operations.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Who is responsible for a sewer lateral backup?',
                    'a' => [
                        'The private lateral from the house to the main is usually the owner\'s.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Water damage in South San Francisco? Call (650) 822-6798 and a crew from next door in San Bruno heads over now. See also water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 121,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/millbrae-ca' => [
        'type' => 'area',
        'kind' => 'area',
        'h1' => 'Water Damage Restoration in Millbrae, CA 94030',
        'eyebrow' => 'WATER DAMAGE RESTORATION • MILLBRAE, CALIFORNIA',
        'meta' => [
            'title' => 'Water Damage Restoration Millbrae, CA 94030 | 24/7',
            'description' => 'Water damage restoration in Millbrae, CA 94030. Hillside garages, crawl spaces, condo leaks near the station and sewer backups. Call (650) 822-6798.',
        ],
        'quick_answer' => 'When water damage hits a Millbrae home, shut the main valve, cut power to wet rooms if it is safe, move valuables, take photos and call (650) 822-6798. The crew extracts the water and dries the house with daily readings. Hillside homes, older homes near Broadway and condos by the station each tend to have their own kind of leak.',
        'intro' => [
            'A supply line bursting in a Millbrae Highlands kitchen, runoff in a downhill garage off Magnolia Avenue, water from the unit above in a condo near the station. Millbrae sits right next to San Bruno, so a crew is close.',
        ],
        'trust' => [
            'Millbrae Highlands to the bayside flats',
            'Condo and HOA records',
            'Hillside crawl space drying',
            'Businesses on El Camino Real and Broadway',
        ],
        'cta' => 'Millbrae Water Damage: (650) 822-6798',
        'blocks' => [
            [
                'h2' => 'What we see by home type',
            ],
            [
                'p' => 'Hillside ranches in Millbrae Highlands, Mills Estate and Green Hills: water in crawl spaces after storms, flooded garages, roof leaks and burst galvanized pipes.',
            ],
            [
                'p' => 'Older homes near Broadway, downtown and Marino Vista Park: sewer backups through floor drains, slab leaks under hardwood, water heater failures and ceiling stains from bathrooms above.',
            ],
            [
                'p' => [
                    'text' => 'Condos near Millbrae Station: unit-to-unit leaks, water heater closets and common-area pipe breaks. See condo water damage',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 104,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Services in Millbrae',
            ],
            [
                'p' => [
                    'text' => 'Emergency water extraction , burst pipes , sewage backups , storm flooding , crawl spaces and mold remediation',
                    'links' => [
                        [
                            'anchor' => 'Emergency water extraction',
                            'href' => '/emergency-water-extraction',
                            'pos' => 0,
                        ],
                        [
                            'anchor' => 'burst pipes',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 29,
                        ],
                        [
                            'anchor' => 'sewage backups',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 43,
                        ],
                        [
                            'anchor' => 'storm flooding',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 60,
                        ],
                        [
                            'anchor' => 'crawl spaces',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 77,
                        ],
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 94,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Before the rainy season',
            ],
            [
                'ul' => [
                    'Clean gutters and downspouts',
                    'Check the roof for loose shingles',
                    'Clear the storm drain in front of your home',
                    'Keep garage items on shelves',
                    'Add a trench drain at the bottom of a sloped driveway',
                ],
            ],
            [
                'h2' => 'Millbrae FAQs',
            ],
            [
                'faq' => [
                    'q' => 'How fast can a crew reach Millbrae?',
                    'a' => [
                        'Millbrae borders San Bruno, so a crew leaves as soon as you call.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with Millbrae HOAs?',
                    'a' => [
                        'Yes. Owners, tenants and the HOA get the same records.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why does my hillside home get water underneath?',
                    'a' => [
                        'Runoff from the slope above flows under raised floors and collects on the soil.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you handle businesses near SFO?',
                    'a' => [
                        'Yes, hotels, offices and shops, with after-hours work.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Millbrae home or condo taking on water? Call (650) 822-6798 and a San Bruno crew heads straight over. See also water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 111,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/pacifica-ca' => [
        'type' => 'area',
        'kind' => 'area',
        'h1' => 'Water Damage Restoration in Pacifica, CA 94044',
        'meta' => [
            'title' => 'Water Damage Restoration Pacifica, CA 94044 | 24/7',
            'description' => 'Water damage restoration in Pacifica, CA 94044. Storm water, crawl spaces, burst pipes and coastal mold in Linda Mar, Sharp Park and Vallemar. (650) 822-6798.',
        ],
        'quick_answer' => 'Water damage restoration in Pacifica means fast extraction and dehumidifier drying, because ocean fog keeps wet materials damp and mold can start in one to three days.',
        'trust' => [
            'Linda Mar to Pedro Point',
            'Coastal mold control',
            'Crawl space and garage pump-outs',
            'Records for vacation rental owners',
        ],
        'closing_cta' => 'Water in your Pacifica home? Call (650) 822-6798 and a crew comes over the hill from San Bruno to start drying.',
        'blocks' => [
            [
                'p' => 'On the coast, water damage and mold travel together. A storm pushes water under a Linda Mar door, a crawl space in Vallemar fills after days of rain, a pipe bursts in a Sharp Park bungalow and the salty, foggy air keeps everything wet. Our water damage restoration Pacifica crews extract, dry, sanitize and repair across 94044. Call now and a crew is dispatched immediately.',
            ],
            [
                'h2' => 'Why do Pacifica homes get mold so fast after water damage?',
            ],
            [
                'p' => 'Pacifica sits directly on the ocean, where fog and humid marine air keep indoor humidity high. Wet drywall, wood and carpet stay damp longer, so mold can start within one to three days.',
            ],
            [
                'p' => 'In most of the Bay Area, a wet room left with the windows open slowly dries out. In Pacifica, it often does the opposite. The air coming off the Pacific is cool and close to saturated for much of the year, especially in summer fog season and through the wet winter. That means water damage here has to be dried mechanically, with dehumidifiers and careful measuring, or it turns into a mold problem. It is the single biggest difference between water damage on the coast and water damage over the hill.',
            ],
            [
                'h2' => 'Coastal Water Damage: What Makes Pacifica Different',
            ],
            [
                'h3' => 'Constant Moisture',
            ],
            [
                'p' => 'Fog and marine layer keep walls, closets and crawl spaces damp even without a leak. Add a leak and the moisture has nowhere to go.',
            ],
            [
                'h3' => 'Valleys and Creeks',
            ],
            [
                'p' => 'Pacifica\'s neighborhoods sit in valleys between coastal ridges. San Pedro Creek runs through Linda Mar to the beach, and Calera Creek drains the area near Rockaway Beach. Heavy storms raise these creeks fast and send runoff down the valleys.',
            ],
            [
                'h3' => 'Hillside Runoff',
            ],
            [
                'p' => 'Neighborhoods like Park Pacifica, Pacific Manor and the homes above Linda Mar Boulevard climb steep slopes. Storm water runs downhill into garages, lower rooms and crawl spaces.',
            ],
            [
                'h3' => 'Salt Air and Older Homes',
            ],
            [
                'p' => 'Salty air speeds up corrosion of exterior pipes, hose bibs, water heater fittings and metal flashing. Many Pacifica homes date from the 1950s and 1960s, with plumbing and roofs that are now decades old.',
            ],
            [
                'h3' => 'Wind-Driven Rain',
            ],
            [
                'p' => 'Storms come straight off the ocean with strong winds, pushing rain sideways under shingles, around windows and through siding.',
            ],
            [
                'h2' => 'Pacifica Neighborhoods We Serve',
            ],
            [
                'h3' => 'Linda Mar',
            ],
            [
                'p' => 'The largest neighborhood in town, with many homes from the 1950s and 1960s along Linda Mar Boulevard and the streets around it. Common calls: flooded garages after storms near San Pedro Creek, burst pipes and mold in bathrooms and closets.',
            ],
            [
                'h3' => 'Sharp Park and Fairway Park',
            ],
            [
                'p' => 'Near the beach and the golf course, closer to sea level. Storm water, high groundwater and slow drying in the salty, damp air are the main concerns.',
            ],
            [
                'h3' => 'Rockaway Beach and Pedro Point',
            ],
            [
                'p' => 'Oceanfront and near-ocean homes and businesses that take the full force of wind and salt. Roof and window leaks are common.',
            ],
            [
                'h3' => 'Vallemar and Park Pacifica',
            ],
            [
                'p' => 'Homes on the slopes of the valleys, often over crawl spaces. Runoff and crawl space water after long storms are typical.',
            ],
            [
                'h3' => 'Pacific Manor, Edgemar and Westview',
            ],
            [
                'p' => 'Northern neighborhoods near Highway 1 and the coastal bluffs, with older homes and plenty of fog. Mold and moisture problems come up often.',
            ],
            [
                'h2' => 'Mold After Water Damage in Pacifica',
            ],
            [
                'p' => 'Mold removal Pacifica homeowners ask about almost always starts with water: a leak that was not dried properly, a crawl space that flooded, or a slow drip behind a wall. Fast drying is the best protection.',
            ],
            [
                'p' => 'If mold has already started:',
            ],
            [
                'ul' => [
                    'The area is sealed off with plastic and negative air pressure so spores do not spread',
                    'HEPA air scrubbers clean the air during work',
                    'Moldy drywall, insulation and carpet are removed and bagged',
                    'Framing and hard surfaces are cleaned and treated',
                    'The area is dried to normal levels so mold does not return',
                ],
            ],
            [
                'p' => [
                    'text' => 'Coastal mold prevention also means changing how the house handles moisture day to day: running bath fans longer, using a dehumidifier in damp rooms, keeping furniture off exterior walls, and checking the crawl space after storms. More detail is in the fog and mold prevention guide.',
                    'links' => [
                        [
                            'anchor' => 'fog and mold prevention guide',
                            'href' => '/resources/peninsula-fog-mold-prevention',
                            'pos' => 282,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Every Water Damage Service, Available in Pacifica',
            ],
            [
                'h3' => 'Emergency Water Extraction in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Standing water pumped out of floors, garages and crawl spaces. See emergency water extraction.',
                    'links' => [
                        [
                            'anchor' => 'emergency water extraction',
                            'href' => '/emergency-water-extraction',
                            'pos' => 94,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Structural Drying in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Dehumidifiers and air movers sized for coastal humidity, with daily readings. See structural drying.',
                    'links' => [
                        [
                            'anchor' => 'structural drying',
                            'href' => '/structural-drying',
                            'pos' => 100,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Storm and Flood Cleanup in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Water from creeks, streets and hillsides cleaned out, disinfected and dried. See storm and flood damage.',
                    'links' => [
                        [
                            'anchor' => 'storm and flood damage',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 104,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Crawl Space Water Damage in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Pump-out and drying under raised homes in the valleys and hills. See crawl space water damage.',
                    'links' => [
                        [
                            'anchor' => 'crawl space water damage',
                            'href' => '/crawl-space-water-damage',
                            'pos' => 94,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Burst Pipe Cleanup in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Older pipes and salt-corroded fittings that fail. See burst pipe water damage.',
                    'links' => [
                        [
                            'anchor' => 'burst pipe water damage',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 78,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Sewage Backup Cleanup in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Category 3 cleanup after sewer and drain backups. See sewage backup cleanup.',
                    'links' => [
                        [
                            'anchor' => 'sewage backup cleanup',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 76,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Flooded Garage Cleanup in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Runoff into garages and lower-level units. See flooded garage cleanup.',
                    'links' => [
                        [
                            'anchor' => 'flooded garage cleanup',
                            'href' => '/garage-in-law-unit-flooding',
                            'pos' => 70,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Roof Leak and Ceiling Water Damage in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Wind-driven rain off the ocean. See ceiling water damage.',
                    'links' => [
                        [
                            'anchor' => 'ceiling water damage',
                            'href' => '/roof-leak-ceiling-water-damage',
                            'pos' => 57,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Mold Remediation in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Containment, removal and drying. See mold remediation.',
                    'links' => [
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 54,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Slab and Hidden Leaks in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Leaks under floors and inside walls. See slab leak water damage.',
                    'links' => [
                        [
                            'anchor' => 'slab leak water damage',
                            'href' => '/slab-leak-hidden-leak-water-damage',
                            'pos' => 64,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Water Heater and Appliance Leaks in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Tanks, washers, dishwashers and fridge lines. See water heater leak cleanup.',
                    'links' => [
                        [
                            'anchor' => 'water heater leak cleanup',
                            'href' => '/water-heater-appliance-leak',
                            'pos' => 76,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Condo and Rental Water Damage in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Unit-to-unit leaks and vacation rentals. See condo water damage.',
                    'links' => [
                        [
                            'anchor' => 'condo water damage',
                            'href' => '/condo-water-damage',
                            'pos' => 64,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Commercial Water Damage in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Shops, restaurants and hotels along Highway 1, Palmetto Avenue and the Linda Mar shopping center area. See commercial water damage.',
                    'links' => [
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 131,
                        ],
                    ],
                ],
            ],
            [
                'h3' => 'Hardwood Floor Drying in Pacifica',
            ],
            [
                'p' => [
                    'text' => 'Wood floors dried in place before they cup. See hardwood floor water damage.',
                    'links' => [
                        [
                            'anchor' => 'hardwood floor water damage',
                            'href' => '/hardwood-floor-water-damage',
                            'pos' => 76,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Water Damage Repair in Pacifica, CA: Step by Step',
            ],
            [
                'p' => 'Water damage repair Pacifica CA homeowners need follows a clear path:',
            ],
            [
                'ul' => [
                    'Call (650) 822-6798 and a crew is dispatched immediately',
                    'The source is stopped and the area made safe',
                    'Moisture is mapped with meters and thermal cameras',
                    'Water is extracted and wet materials that cannot be saved are removed',
                    'Surfaces are cleaned and treated to prevent mold',
                    'Dehumidifiers run until readings reach normal levels, which often takes a little longer on the coast',
                    'Drywall, flooring and finishes are repaired',
                ],
            ],
            [
                'h2' => 'Getting Ready for Storm Season in Pacifica',
            ],
            [
                'p' => 'Pacifica\'s rainy season brings strong storms straight off the ocean. A few steps before winter go a long way:',
            ],
            [
                'ul' => [
                    'Clear gutters, downspouts and the storm drain by your home',
                    'Pick up sandbags early; the city has offered them behind the Linda Mar fire station at 1100 Linda Mar Boulevard',
                    'Move valuables off garage floors',
                    'Check that crawl space vents and foundation drains are clear',
                    'Test your sump pump and keep a battery backup',
                    'Know where your main water shutoff and breaker panel are',
                    'Sign up for San Mateo County emergency alerts',
                ],
            ],
            [
                'h2' => 'Vacation Rentals and Second Homes',
            ],
            [
                'p' => 'Pacifica has many short-term rentals and second homes that sit empty for days or weeks. A leak in an empty house can run for a long time before anyone notices. Water leak sensors with phone alerts, a smart shutoff valve, and a neighbor or manager who checks in after storms can prevent a small leak from becoming a major loss. If you find damage after a stay, call right away and the crew documents everything for your records and insurance.',
            ],
            [
                'h2' => 'Frequently Asked Questions About Water Damage in Pacifica',
            ],
            [
                'faq' => [
                    'q' => 'Do you cover all of Pacifica?',
                    'a' => [
                        'Yes. Every neighborhood in 94044 is covered, from Pacific Manor and Edgemar in the north to Linda Mar and Pedro Point in the south.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why does drying take longer in Pacifica?',
                    'a' => [
                        'The ocean air is humid much of the year, so materials release moisture slowly. Dehumidifiers are essential, and drying may take a day or two longer than inland.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I open windows to dry my house?',
                    'a' => [
                        'Usually not on the coast. Damp marine air can add moisture rather than remove it. Keep windows closed and let dehumidifiers do the work.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is flood damage from creeks covered by insurance?',
                    'a' => [
                        'Outside flooding is usually excluded from homeowners policies and needs separate flood coverage. Check your policy.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How quickly can mold grow in Pacifica?',
                    'a' => [
                        'On wet materials in humid coastal air, mold can start in 24 to 72 hours, so drying should begin right away.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work on vacation rentals?',
                    'a' => [
                        'Yes. Short-term rentals and second homes are covered, with documentation for owners and property managers.',
                    ],
                ],
            ],
            [
                'h2' => 'Rooms Built Into Pacifica Hillsides',
            ],
            [
                'p' => 'In neighborhoods like Park Pacifica, Vallemar and the slopes above Linda Mar, many homes have lower rooms built partly into the hillside. These rooms have an uphill wall against the soil, and after long storms water can seep through that wall or the slab. Damp carpet, a musty smell and mold along the base of that wall are common signs. Drying these rooms takes dehumidifiers, and long-term fixes include drainage behind the wall and a dehumidifier running during the wet months.',
            ],
            [
                'h2' => 'Coastal Homes Left Empty',
            ],
            [
                'p' => 'Homes that sit empty for part of the year, whether vacation rentals or second homes, are at higher risk on the coast. A leak can run unnoticed, and closed-up houses in humid air grow mold quickly. A smart water shutoff, leak sensors and a humidity monitor with phone alerts are simple ways to protect an empty home. Ask a neighbor or property manager to walk through after big storms, and check the garage, crawl space and lower rooms first, since that is where water usually shows up before anything else.',
            ],
            [
                'h2' => 'Nearby Areas We Serve',
            ],
            [
                'p' => [
                    'text' => 'The same crews also cover San Bruno, South San Francisco and Millbrae.',
                    'links' => [
                        [
                            'anchor' => 'San Bruno',
                            'href' => '/',
                            'pos' => 36,
                        ],
                        [
                            'anchor' => 'South San Francisco',
                            'href' => '/south-san-francisco-ca',
                            'pos' => 102,
                        ],
                        [
                            'anchor' => 'Millbrae',
                            'href' => '/millbrae-ca',
                            'pos' => 183,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Crawl Spaces on the Coast',
            ],
            [
                'p' => 'Many Pacifica homes sit over crawl spaces, and on the coast those spaces almost never fully dry out on their own. Foundation vents bring in cool, damp ocean air, and the soil underneath holds moisture after every storm. When a crawl space also takes on storm water or a pipe leak, the framing above can stay wet for weeks. Pump-out, removal of soaked insulation, and dehumidifiers running under the house are the only reliable way to get it dry. Afterward, a heavier vapor barrier and good drainage on the uphill side of the home help keep it that way.',
            ],
            [
                'h2' => 'Salt Air and Plumbing Corrosion',
            ],
            [
                'p' => 'Salty ocean air is hard on metal. In Pacifica, exterior hose bibs, water heater fittings, gas lines, metal flashing and even the copper or galvanized pipes close to vents and openings corrode faster than they would inland. Small leaks at corroded fittings can drip for a long time before anyone notices. A yearly look at exposed plumbing in the garage, crawl space and around the water heater can catch corrosion before it turns into a leak.',
            ],
            [
                'h2' => 'Businesses Along Highway 1 and Palmetto Avenue',
            ],
            [
                'p' => 'Restaurants, shops and hotels near the beach and along Highway 1 face the same wind, salt and storms as homes, often with large windows and older roofs. When water gets in, the goal is to get the business back open quickly. The crew can section off wet areas, dry in phases and schedule disruptive work after hours.',
            ],
            [
                'h2' => 'Call for Water Damage Restoration in Pacifica',
            ],
            [
                'p' => 'On the coast, every hour counts. For water damage restoration in Pacifica, from creek flooding to a hidden leak, call (650) 822-6798. A crew is dispatched immediately anywhere in 94044, and mold removal in Pacifica starts with getting everything dry. For any water damage repair Pacifica CA homes need, the number is the same.',
            ],
        ],
        'eyebrow' => 'WATER DAMAGE RESTORATION • PACIFICA, CALIFORNIA',
    ],
    '/burlingame-ca' => [
        'type' => 'area',
        'kind' => 'area',
        'h1' => 'Water Damage Restoration in Burlingame, CA 94010',
        'eyebrow' => 'WATER DAMAGE RESTORATION • BURLINGAME, CALIFORNIA',
        'meta' => [
            'title' => 'Water Damage Restoration Burlingame, CA | Basements',
            'description' => 'Water damage restoration in Burlingame, CA 94010. Basement flooding, plaster walls and original floors dried with care. Call (650) 822-6798 any hour.',
        ],
        'quick_answer' => 'Many early-1900s Burlingame homes have basements that take on groundwater and runoff in long storms. Water damage restoration here means pumping out the basement, drying plaster and original hardwood slowly so they aren\'t damaged, and fixing sewer and drain backups. Call (650) 822-6798.',
        'intro' => [
            'A basement filling during a week of rain, a pipe failing inside an Easton Addition wall, a leak above a shop on Burlingame Avenue. Burlingame\'s older homes need careful drying, because plaster, old-growth wood and original oak react differently from new drywall.',
        ],
        'trust' => [
            'Basement pump-out and drying',
            'Plaster and original hardwood dried gently',
            'Downtown shops and Bayfront hotels',
            'Crew comes from next door in San Bruno',
        ],
        'cta' => 'Call (650) 822-6798 for Burlingame',
        'blocks' => [
            [
                'h2' => 'Why older Burlingame homes need a different approach',
            ],
            [
                'ul' => [
                    'Basements and below-grade rooms that take on groundwater',
                    'Plaster walls that hold water longer than drywall',
                    'Original oak floors worth saving',
                    'Old cast iron and clay sewer laterals',
                    'Large street trees whose roots crack laterals and clog gutters',
                ],
            ],
            [
                'h2' => 'Basement flooding: what to do',
            ],
            [
                'ul' => [
                    'Shut off power to the basement if it is safe',
                    'Move belongings off the floor',
                    'Photograph everything',
                    'Call (650) 822-6798',
                ],
            ],
            [
                'h2' => 'Neighborhoods we serve',
            ],
            [
                'ul' => [
                    'Easton Addition: older homes, basements and original floors',
                    'Ray Park: mid-century homes with aging plumbing',
                    'Burlingame Hills and Mills Canyon: hillside moisture',
                    'Broadway and Burlingame Avenue: storefronts and mixed-use buildings',
                    'The Bayfront along Airport Boulevard: hotels and offices',
                ],
            ],
            [
                'h2' => 'Services in Burlingame',
            ],
            [
                'p' => [
                    'text' => 'Emergency water extraction , structural drying , burst pipes , sewage backups , storm flooding , mold remediation , hardwood floor drying and commercial water damage',
                    'links' => [
                        [
                            'anchor' => 'Emergency water extraction',
                            'href' => '/emergency-water-extraction',
                            'pos' => 0,
                        ],
                        [
                            'anchor' => 'structural drying',
                            'href' => '/structural-drying',
                            'pos' => 29,
                        ],
                        [
                            'anchor' => 'burst pipes',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 49,
                        ],
                        [
                            'anchor' => 'sewage backups',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 63,
                        ],
                        [
                            'anchor' => 'storm flooding',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 80,
                        ],
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 97,
                        ],
                        [
                            'anchor' => 'hardwood floor drying',
                            'href' => '/hardwood-floor-water-damage',
                            'pos' => 116,
                        ],
                        [
                            'anchor' => 'commercial water damage',
                            'href' => '/commercial-water-damage',
                            'pos' => 142,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'After a basement flood',
            ],
            [
                'ul' => [
                    'Install a backwater valve if the basement had a sewer backup',
                    'Add or service a sump pump with battery backup',
                    'Clean gutters often in fall when street trees drop leaves',
                    'Seal foundation cracks and improve grading',
                ],
            ],
            [
                'h2' => 'Burlingame FAQs',
            ],
            [
                'faq' => [
                    'q' => 'Can plaster walls be dried instead of replaced?',
                    'a' => [
                        'Often, yes. They are dried slowly with controlled humidity and checked daily.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why does my basement flood only in long storms?',
                    'a' => [
                        'Groundwater rises after days of rain and pushes through walls and the floor.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with Burlingame Avenue businesses?',
                    'a' => [
                        'Yes, with after-hours work so shops and restaurants can stay open.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How fast can a crew get to Burlingame?',
                    'a' => [
                        'Burlingame is next to San Bruno, so a crew heads out as soon as you call.',
                    ],
                ],
            ],
            [
                'p' => [
                    'text' => 'Basement taking on water in Burlingame? Call (650) 822-6798 and a crew is on its way from San Bruno. Our main service area is water damage restoration in San Bruno',
                    'links' => [
                        [
                            'anchor' => 'water damage restoration in San Bruno',
                            'href' => '/',
                            'pos' => 126,
                        ],
                    ],
                ],
            ],
        ],
    ],
    '/brisbane-ca' => [
        'type' => 'area',
        'kind' => 'area',
        'h1' => 'Water Damage Restoration in Brisbane, CA 94005',
        'meta' => [
            'title' => 'Water Damage Restoration Brisbane, CA 94005 | 24/7',
            'description' => 'Water damage restoration in Brisbane, CA 94005. San Bruno Mountain runoff, flooded garages, retaining wall seepage and Sierra Point offices. (650) 822-6798.',
        ],
        'quick_answer' => 'Water damage restoration in Brisbane mostly means dealing with runoff from San Bruno Mountain: pumping out street-level garages and lower rooms, drying rooms built into the hillside and cleaning up the dirt the water carries in.',
        'trust' => [
            'Central Brisbane to Sierra Point',
            'Hillside and retaining wall seepage',
            'Garage and lower room pump-outs',
            'After-hours work for businesses',
        ],
        'closing_cta' => 'Runoff in your Brisbane garage or lower floor? Call (650) 822-6798 and a crew comes over from San Bruno right away.',
        'blocks' => [
            [
                'p' => 'Brisbane homes are built right into the slopes of San Bruno Mountain, and when winter storms hit, the water comes downhill fast. Our water damage restoration Brisbane crews pump out flooded garages and lower rooms, dry crawl spaces, clean up sewage and repair the damage across 94005, from Central Brisbane to Sierra Point. Call now and a crew is dispatched immediately.',
            ],
            [
                'h2' => 'How does San Bruno Mountain runoff affect Brisbane homes?',
            ],
            [
                'p' => 'During heavy rain, water from the mountain\'s steep slopes flows down streets, driveways and through soil into garages, lower floors and crawl spaces of homes below.',
            ],
            [
                'p' => 'Brisbane is a small hillside town tucked between San Bruno Mountain and the Bay. Most homes in Central Brisbane sit on narrow, steep lots, many with garages at street level and living space stacked above or behind. Streets like Visitacion Avenue and the winding roads above it climb sharply. That layout makes Brisbane charming, and it also means storm water has a long, fast path downhill. The lower your home sits on the slope, and the more of it is at or below street level, the more runoff it sees.',
            ],
            [
                'h2' => 'How Water Gets Into Brisbane Homes',
            ],
            [
                'h3' => 'Street and Driveway Runoff',
            ],
            [
                'p' => 'On steep streets, rain turns into a fast sheet of water. Driveways that slope toward a garage guide it straight under the door.',
            ],
            [
                'h3' => 'Subsurface Water',
            ],
            [
                'p' => 'Rain soaks the hillside above, then moves underground toward foundations. It seeps through retaining walls, foundation walls and slab joints.',
            ],
            [
                'h3' => 'Retaining Walls',
            ],
            [
                'p' => 'Many Brisbane lots rely on retaining walls. When weep holes clog or drainage behind the wall fails, water builds up and pushes through into lower rooms.',
            ],
            [
                'h3' => 'Wind-Driven Rain',
            ],
            [
                'p' => 'Storms crossing the mountain bring strong gusts. Rain gets pushed under shingles, around windows and through older siding.',
            ],
            [
                'h3' => 'Aging Plumbing',
            ],
            [
                'p' => 'Many homes date from the mid-1900s, with original galvanized pipes and older sewer laterals that fail with age.',
            ],
            [
                'h2' => 'Hillside Runoff Damage: What It Looks Like',
            ],
            [
                'p' => 'Hillside runoff damage in Brisbane usually shows up as:',
            ],
            [
                'ul' => [
                    'Water across a garage floor after a storm',
                    'Wet carpet or flooring in a lower-level bedroom or family room',
                    'Damp drywall along the uphill wall of the house',
                    'Musty smells in rooms built into the hillside',
                    'Standing water or mud in a crawl space',
                    'Efflorescence, a white powder, on concrete and block walls',
                ],
            ],
            [
                'p' => 'If any of these show up, call right away. Runoff is usually contaminated with soil, debris and bacteria, so it needs cleaning and disinfection along with drying.',
            ],
            [
                'h2' => 'Water Damage Services in Brisbane',
            ],
            [
                'p' => 'Every service is available in Brisbane 94005, for homes and businesses:',
            ],
            [
                'ul' => [
                    [
                        'text' => 'Emergency water extraction in Brisbane: pumps for garages, lower rooms and crawl spaces',
                        'links' => [
                            [
                                'anchor' => 'Emergency water extraction in Brisbane',
                                'href' => '/emergency-water-extraction',
                                'pos' => 88,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Structural drying in Brisbane: dehumidifiers and daily readings',
                        'links' => [
                            [
                                'anchor' => 'Structural drying in Brisbane',
                                'href' => '/structural-drying',
                                'pos' => 64,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Flooded garage cleanup in Brisbane: street-level garages and lower units',
                        'links' => [
                            [
                                'anchor' => 'Flooded garage cleanup in Brisbane',
                                'href' => '/garage-in-law-unit-flooding',
                                'pos' => 73,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Storm and flood cleanup in Brisbane: runoff and storm water',
                        'links' => [
                            [
                                'anchor' => 'Storm and flood cleanup in Brisbane',
                                'href' => '/storm-flood-water-damage',
                                'pos' => 60,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Crawl space water damage in Brisbane: water under raised floors',
                        'links' => [
                            [
                                'anchor' => 'Crawl space water damage in Brisbane',
                                'href' => '/crawl-space-water-damage',
                                'pos' => 64,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Burst pipe cleanup in Brisbane: older supply lines',
                        'links' => [
                            [
                                'anchor' => 'Burst pipe cleanup in Brisbane',
                                'href' => '/burst-pipe-water-damage',
                                'pos' => 51,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Sewage backup cleanup in Brisbane: Category 3 cleanup',
                        'links' => [
                            [
                                'anchor' => 'Sewage backup cleanup in Brisbane',
                                'href' => '/sewage-backup-cleanup',
                                'pos' => 54,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Roof leak and ceiling water damage in Brisbane: wind-driven rain',
                        'links' => [
                            [
                                'anchor' => 'Roof leak and ceiling water damage in Brisbane',
                                'href' => '/roof-leak-ceiling-water-damage',
                                'pos' => 65,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Slab and hidden leaks in Brisbane: leaks under floors and in walls',
                        'links' => [
                            [
                                'anchor' => 'Slab and hidden leaks in Brisbane',
                                'href' => '/slab-leak-hidden-leak-water-damage',
                                'pos' => 67,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Water heater and appliance leaks in Brisbane',
                        'links' => [
                            [
                                'anchor' => 'Water heater and appliance leaks in Brisbane',
                                'href' => '/water-heater-appliance-leak',
                                'pos' => 45,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Mold remediation in Brisbane: fog and hillside moisture',
                        'links' => [
                            [
                                'anchor' => 'Mold remediation in Brisbane',
                                'href' => '/mold-remediation',
                                'pos' => 56,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Condo and apartment water damage in Brisbane',
                        'links' => [
                            [
                                'anchor' => 'Condo and apartment water damage in Brisbane',
                                'href' => '/condo-water-damage',
                                'pos' => 45,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Commercial water damage in Brisbane: Sierra Point offices and businesses',
                        'links' => [
                            [
                                'anchor' => 'Commercial water damage in Brisbane',
                                'href' => '/commercial-water-damage',
                                'pos' => 73,
                            ],
                        ],
                    ],
                    [
                        'text' => 'Hardwood floor drying in Brisbane',
                        'links' => [
                            [
                                'anchor' => 'Hardwood floor drying in Brisbane',
                                'href' => '/hardwood-floor-water-damage',
                                'pos' => 34,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Commercial Water Damage at Sierra Point and Along Bayshore',
            ],
            [
                'p' => 'Sierra Point, on the Bay side of 101, has office buildings, research space and the Brisbane Marina. Businesses along Bayshore Boulevard and in the industrial area near Old County Road also see water damage from roof leaks, sprinkler breaks and storm water. Water damage repair Brisbane CA businesses need is planned around operations: wet areas are sectioned off, drying runs in phases, and disruptive work can happen after hours. Detailed moisture logs and photos support insurance claims and facility records.',
            ],
            [
                'h2' => 'Our Process in Brisbane',
            ],
            [
                'h3' => 'Immediate Dispatch',
            ],
            [
                'p' => 'Call (650) 822-6798 and a crew is dispatched immediately. Brisbane is just north of San Bruno, so crews are close.',
            ],
            [
                'h3' => 'Stop the Water and Make It Safe',
            ],
            [
                'p' => 'The source is stopped where possible. During storms, temporary steps like diverting water or sandbagging may come first. Power to wet areas is shut off.',
            ],
            [
                'h3' => 'Pump Out and Clean Up',
            ],
            [
                'p' => 'Water, mud and debris are removed from garages, lower rooms and crawl spaces.',
            ],
            [
                'h3' => 'Remove Damaged Materials',
            ],
            [
                'p' => 'Carpet, pad, drywall and insulation soaked by runoff are removed.',
            ],
            [
                'h3' => 'Clean and Disinfect',
            ],
            [
                'p' => 'Runoff is contaminated, so surfaces are cleaned and treated.',
            ],
            [
                'h3' => 'Dry',
            ],
            [
                'p' => 'Dehumidifiers and air movers dry the structure to normal moisture levels.',
            ],
            [
                'h3' => 'Repair',
            ],
            [
                'p' => 'Drywall, flooring and finishes are restored.',
            ],
            [
                'h2' => 'Keeping Runoff Out of a Brisbane Home',
            ],
            [
                'p' => 'After the dry-out, these steps can make a real difference on a hillside lot:',
            ],
            [
                'ul' => [
                    'Keep retaining wall weep holes and drains clear',
                    'Install a trench drain where the driveway meets the garage',
                    'Extend downspouts away from the foundation, ideally into a drain line',
                    'Seal cracks in garage slabs and foundation walls',
                    'Keep stored items in garages on shelves or in sealed bins',
                    'Clear the storm drain on your street before big storms',
                    'Consider a sump pump for lower rooms that flood repeatedly',
                ],
            ],
            [
                'h2' => 'Fog, Wind and Moisture on San Bruno Mountain',
            ],
            [
                'p' => [
                    'text' => 'Brisbane sits in the path of fog and wind coming over San Bruno Mountain. Rooms built into the hillside, especially lower levels with an uphill wall against soil, stay cool and damp. After a water loss, these rooms need mechanical drying with dehumidifiers, and they benefit from a dehumidifier long-term to keep mold away. See the fog and mold prevention guide.',
                    'links' => [
                        [
                            'anchor' => 'fog and mold prevention guide',
                            'href' => '/resources/peninsula-fog-mold-prevention',
                            'pos' => 362,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Frequently Asked Questions About Water Damage in Brisbane',
            ],
            [
                'faq' => [
                    'q' => 'Do you serve all of Brisbane?',
                    'a' => [
                        'Yes. All of 94005 is covered, including Central Brisbane, the hillside streets, Sierra Point and the Bayshore area.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How quickly can a crew get to Brisbane?',
                    'a' => [
                        'A crew is dispatched immediately after your call. Brisbane borders South San Francisco and is close to San Bruno.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is runoff damage covered by insurance?',
                    'a' => [
                        'Surface water and outside flooding are often excluded from homeowners policies. Damage from a burst pipe or appliance is often covered. Check your policy.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why does my lower level smell musty after storms?',
                    'a' => [
                        'Water from the hillside may be seeping through the uphill wall or slab, keeping materials damp and feeding mold. A moisture check can find it.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Do you work with businesses at Sierra Point?',
                    'a' => [
                        'Yes. Offices, research space and businesses are covered, with after-hours scheduling.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can retaining wall drainage cause water damage?',
                    'a' => [
                        'Yes. When drainage behind a retaining wall clogs, water builds up and can push into lower rooms.',
                    ],
                ],
            ],
            [
                'h2' => 'Water Damage in Brisbane by Season',
            ],
            [
                'h3' => 'Winter Storms',
            ],
            [
                'p' => 'Most Brisbane water damage happens between November and March, when storms bring heavy rain and wind across San Bruno Mountain. Runoff floods garages and lower rooms, crawl spaces fill, and roofs leak.',
            ],
            [
                'h3' => 'Spring',
            ],
            [
                'p' => 'After long wet winters, slow seepage through hillside walls and slabs continues for weeks. Musty smells and mold often appear now.',
            ],
            [
                'h3' => 'Summer Fog',
            ],
            [
                'p' => 'Fog and wind keep homes on the hillside cool and damp, especially lower levels. Bathroom and closet mold are common.',
            ],
            [
                'h3' => 'Year-Round',
            ],
            [
                'p' => 'Burst pipes, water heater leaks, appliance failures and sewer backups can happen any time.',
            ],
            [
                'h2' => 'Protecting Belongings in a Brisbane Garage',
            ],
            [
                'p' => 'Because street-level garages take the first hit in a storm, store belongings on shelves at least a foot off the floor and use plastic bins with lids instead of cardboard. Raise the water heater and washer on platforms if possible, and keep extension cords and power strips off the floor. Before a big storm, move anything valuable to an upper level of the house.',
            ],
            [
                'h2' => 'Neighbors Downhill and Uphill',
            ],
            [
                'p' => 'On steep streets, water from one property often affects the next. A clogged drain or broken pipe uphill can send water toward homes below. Talking with neighbors about drainage, keeping shared drains clear, and letting each other know about leaks can prevent damage for everyone on the slope.',
            ],
            [
                'h2' => 'Mold in Hillside Rooms',
            ],
            [
                'p' => 'Lower rooms built into the slope are the most common place for mold in Brisbane homes. The uphill wall stays cold and damp, and furniture pushed against it blocks airflow. Signs include a musty smell, dark spots at the base of the wall, and damp carpet along that side of the room. Moving furniture away from the wall, running a dehumidifier and improving drainage outside are the first steps. If mold is already growing, the affected area should be contained and removed properly. See mold remediation.',
            ],
            [
                'h2' => 'Questions to Ask Before Rebuilding a Lower Level',
            ],
            [
                'p' => 'Before putting back drywall and flooring in a room that took on runoff, ask where the water came in, whether drainage outside has been improved, and whether moisture-resistant materials make sense for that room. Fixing the cause first keeps the same room from flooding again.',
            ],
            [
                'h2' => 'Nearby Areas We Serve',
            ],
            [
                'p' => [
                    'text' => 'The same crews also cover South San Francisco, San Bruno and Pacifica.',
                    'links' => [
                        [
                            'anchor' => 'South San Francisco',
                            'href' => '/south-san-francisco-ca',
                            'pos' => 46,
                        ],
                        [
                            'anchor' => 'San Bruno',
                            'href' => '/',
                            'pos' => 125,
                        ],
                        [
                            'anchor' => 'Pacifica',
                            'href' => '/pacifica-ca',
                            'pos' => 183,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Living on a Steep Lot: Water Damage Risks by Level',
            ],
            [
                'p' => 'Many Brisbane homes are built in layers down the hillside. Each level faces different risks.',
            ],
            [
                'h3' => 'Street-Level Garage',
            ],
            [
                'p' => 'The garage often sits right at street level, at the bottom of the driveway. It takes the first hit from street runoff and is where water heaters, washers and stored belongings usually are.',
            ],
            [
                'h3' => 'Lower Living Levels',
            ],
            [
                'p' => 'Rooms built into the slope have an uphill wall against soil. After long storms, water can seep through that wall or the slab, causing damp carpet, musty smells and mold.',
            ],
            [
                'h3' => 'Main and Upper Floors',
            ],
            [
                'p' => 'These levels are more exposed to wind-driven rain through roofs, windows and siding. Bathroom and kitchen leaks here can travel down into the levels below.',
            ],
            [
                'p' => 'Knowing which level is most at risk helps you decide where to put leak sensors, where to keep valuables, and where to check first after a storm.',
            ],
            [
                'h2' => 'Older Homes in Central Brisbane',
            ],
            [
                'p' => 'Central Brisbane has many homes from the middle of the last century, along with newer construction mixed in. Older homes may still have original galvanized supply lines, cast iron drains and aging sewer laterals. Signs like low water pressure, rusty water, slow drains and recurring small leaks are worth a plumber\'s attention before something fails. If a pipe does burst, shut off the main valve right away and call for extraction and drying.',
            ],
            [
                'h2' => 'Apartments and Multi-Unit Buildings in Brisbane',
            ],
            [
                'p' => 'Brisbane has a number of small apartment buildings and multi-unit homes. In these, a leak in an upper unit can reach units below, and a backup in a shared sewer line can affect several ground-floor units. The crew checks every affected unit, dries each one, and keeps separate records for owners, tenants and property managers.',
            ],
            [
                'h2' => 'Safety First on Steep Properties',
            ],
            [
                'p' => 'Steep stairs, wet decks and slippery driveways are real hazards during and after storms. If reaching a flooded garage or lower level means walking down wet outdoor stairs in the dark, wait for the crew or for daylight. Never walk into standing water where electrical outlets or appliances may be submerged. Your safety comes before any belongings. When the crew arrives, they bring lighting and equipment to work safely on steep sites and in tight lower levels.',
            ],
            [
                'h2' => 'Call for Water Damage Restoration in Brisbane',
            ],
            [
                'p' => 'When the mountain sends water your way, act fast. For water damage restoration in Brisbane and any water damage repair Brisbane CA homes and businesses need, call (650) 822-6798. A crew is dispatched immediately anywhere in 94005.',
            ],
        ],
        'eyebrow' => 'WATER DAMAGE RESTORATION • BRISBANE, CALIFORNIA',
    ],
    '/resources/san-bruno-sewer-lateral-inspection' => [
        'type' => 'blog',
        'kind' => 'blog',
        'h1' => 'San Bruno Sewer Lateral Inspection: What Home Sellers and Buyers Should Know',
        'meta' => [
            'title' => 'San Bruno Sewer Lateral Inspection: Guide for Sellers & Buyers',
            'description' => 'How San Bruno\'s point-of-sale sewer lateral inspection works, who pays, and how it ties to sewage backups. Questions? Call (650) 822-6798.',
        ],
        'blocks' => [
            [
                'p' => 'If you are selling a home in San Bruno, there is one requirement that catches many owners off guard: the point-of-sale sewer lateral inspection. It can add time and cost to a sale, and if the lateral fails, it can lead to sewage backups long before you ever list the house. This guide explains the rule in plain language, what it means for owners, and how it connects to the sewage backups our crews clean up.',
            ],
            [
                'h2' => 'Do you need a sewer lateral inspection to sell a home in San Bruno?',
            ],
            [
                'p' => 'Yes. San Bruno requires a sewer lateral inspection when a property is sold. If the lateral is defective, it must be repaired or replaced, and the owner covers the cost.',
            ],
            [
                'p' => 'The city began enforcing this point-of-sale requirement on May 8, 2015. It is part of San Bruno\'s effort to reduce sewage overflows and stop rainwater and groundwater from leaking into the sewer system through cracked private pipes. Always check the City of San Bruno Public Works page for the current process and forms before you list.',
            ],
            [
                'h2' => 'What Is a Sewer Lateral?',
            ],
            [
                'p' => 'A sewer lateral is the private pipe that carries wastewater from your house to the public sewer main, usually under the street. Everything from your toilets, sinks, showers and washing machine flows through it. In San Bruno, the property owner is responsible for maintaining, repairing and replacing the private lateral.',
            ],
            [
                'p' => 'In older homes, laterals are often:',
            ],
            [
                'ul' => [
                    'Clay pipe, which cracks and lets roots in at the joints',
                    'Cast iron, which corrodes and develops holes over time',
                    'Orangeburg or other early materials that deform and collapse',
                ],
            ],
            [
                'p' => 'Many San Bruno homes were built in the 1940s through the 1960s, so a large share of laterals in the city are now 60 or more years old.',
            ],
            [
                'h2' => 'How the Point-of-Sale Process Generally Works',
            ],
            [
                'p' => 'The exact steps come from the city, but the process usually looks like this:',
            ],
            [
                'ul' => [
                    'The lateral is inspected, typically with a video camera run through the pipe from a cleanout',
                    'The video is reviewed for cracks, roots, offset joints, sags and breaks',
                    'If the lateral passes, the owner receives documentation of compliance',
                    'If it fails, the lateral must be repaired or replaced before or as part of the sale',
                    'In some cases, the city allows a time extension with a deposit placed in escrow so the work can be finished after closing',
                ],
            ],
            [
                'p' => 'The city\'s code notes that owners remain responsible for the full cost of compliance, which may be more than any escrow deposit. Buyers and sellers usually negotiate who pays as part of the sale.',
            ],
            [
                'h2' => 'How Much Does Sewer Lateral Work Cost?',
            ],
            [
                'p' => 'Costs vary widely with the length of the lateral, its depth, whether it runs under a driveway or tree, and the repair method. A simple spot repair costs far less than a full replacement. Trenchless methods such as pipe bursting or lining can reduce digging but are not right for every pipe. Get written quotes from more than one plumbing contractor, and ask exactly what each quote includes, such as permits, cleanouts and surface restoration.',
            ],
            [
                'h2' => 'Why a Bad Lateral Matters Even If You Are Not Selling',
            ],
            [
                'p' => 'A defective lateral is not just a paperwork problem. It is one of the most common causes of sewage backups in San Bruno homes. Roots grow into cracks, catch paper and debris, and eventually block the line. When that happens, wastewater has nowhere to go and comes back up through the lowest drain in the house: a basement floor drain, a ground-floor shower or a toilet.',
            ],
            [
                'p' => 'Warning signs of a failing lateral:',
            ],
            [
                'ul' => [
                    'Gurgling toilets or drains',
                    'Several fixtures draining slowly at the same time',
                    'Water backing up in a shower when the washing machine drains',
                    'Sewer odors in the house or yard',
                    'Unusually green or soggy patches in the yard above the line',
                ],
            ],
            [
                'p' => 'If you see these signs, have the line inspected before it backs up.',
            ],
            [
                'h2' => 'What to Do If Sewage Backs Up Into Your Home',
            ],
            [
                'ul' => [
                    'Stop using water in the house: no flushing, laundry or showers',
                    'Keep everyone, especially children and pets, away from the area',
                    'Do not touch sewage with bare hands',
                    'Turn off power to the area if you can reach the panel safely',
                    'Call a plumber to clear the line',
                    'Call (650) 822-6798 for cleanup',
                ],
            ],
            [
                'p' => [
                    'text' => 'Sewage is Category 3 water. Carpet, pad, drywall and other porous materials it touched need to be removed, and everything else must be cleaned and disinfected before drying. Details on how that works are on the sewage backup cleanup page.',
                    'links' => [
                        [
                            'anchor' => 'sewage backup cleanup',
                            'href' => '/sewage-backup-cleanup',
                            'pos' => 238,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Backwater Valves: A Simple Layer of Protection',
            ],
            [
                'p' => 'A backwater valve lets wastewater flow out of the house but stops it from flowing back in. If your home sits low, has had backups before, or has a basement or ground-floor drains, ask your plumber whether a backwater valve makes sense when the lateral is repaired or replaced.',
            ],
            [
                'h2' => 'Tips for Sellers',
            ],
            [
                'ul' => [
                    'Schedule the lateral inspection early so a failed result does not delay closing',
                    'Keep copies of the video and report',
                    'Get more than one quote for any repair',
                    'Talk to your agent about how the work and costs will be handled in the sale',
                ],
            ],
            [
                'h2' => 'Tips for Buyers',
            ],
            [
                'ul' => [
                    'Ask for the lateral inspection video and report',
                    'Confirm whether repairs are done before closing or handled with an escrow deposit',
                    'Ask whether the home has had past sewage backups and how they were cleaned up',
                    'Look for signs of past water damage in the lowest floor, crawl space or basement',
                ],
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'Who is responsible for the sewer lateral in San Bruno?',
                    'a' => [
                        'The property owner is responsible for the private lateral from the house to the public sewer main.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'When did San Bruno start requiring point-of-sale inspections?',
                    'a' => [
                        'The city began enforcing the requirement on May 8, 2015.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can a lateral cause sewage to back up into the house?',
                    'a' => [
                        'Yes. Cracked, root-filled or collapsed laterals are a leading cause of sewage backups in older homes.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does homeowners insurance cover sewer backups?',
                    'a' => [
                        'Many policies exclude sewer backup unless you have a specific endorsement. Check your policy.',
                    ],
                ],
            ],
            [
                'h2' => 'Need Help After a Sewage Backup?',
            ],
            [
                'p' => 'If a failing lateral has already sent sewage into your home, call (650) 822-6798. A crew is dispatched immediately to clean up, disinfect and dry the area. Learn more about sewage backup cleanup in San Bruno.',
            ],
        ],
        'crumb' => 'Sewer Lateral Inspection',
    ],
    '/resources/belle-air-storm-flood-checklist' => [
        'type' => 'guide',
        'kind' => 'storm',
        'h1' => 'Belle Air Storm Flooding Checklist: Before, During and After',
        'meta' => [
            'title' => 'Belle Air Flooding Checklist | San Bruno Storm Prep',
            'description' => 'A practical before, during and after storm checklist for Belle Air and low-lying San Bruno homes. Flood help 24/7 at (650) 822-6798.',
        ],
        'blocks' => [
            [
                'p' => 'Belle Air sits in one of the lowest parts of San Bruno, close to SFO and the last stretch of San Bruno Creek before it reaches the Bay. When heavy rain lines up with a high tide, the creek cannot drain well, and water can back up into streets, garages and homes. This checklist walks through what to do before a storm, while it is happening, and after the water goes down.',
            ],
            [
                'p' => 'If water is already inside, skip to After the Water Goes Down and call (650) 822-6798.',
            ],
            [
                'h2' => 'Why does Belle Air flood more than other parts of San Bruno?',
            ],
            [
                'p' => 'Belle Air is low and flat, near where San Bruno Creek meets the Bay. During heavy rain and high tides, creek water and storm drains back up into the neighborhood.',
            ],
            [
                'p' => 'Stormwater from much of San Bruno drains toward San Bruno Creek. The creek runs past highways, the airport and rail lines before reaching a tide gate at the Bay. When the tide is high, that gate limits how fast water can leave. Add a long winter storm, and water has nowhere to go but back up through low storm drains and onto streets like those near 7th Avenue and around SR-380. Regional agencies, including OneShoreline, are working on long-term improvements, but in the meantime, preparation at home makes a real difference.',
            ],
            [
                'h2' => 'Before Storm Season: The Prep Checklist',
            ],
            [
                'p' => 'Do these in the fall, before the first big storm:',
            ],
            [
                'ul' => [
                    'Clear gutters and downspouts, and make sure downspouts carry water away from the house',
                    'Clear leaves and debris from the storm drain in front of your home',
                    'Move valuables, documents and electronics off garage floors and onto shelves',
                    'Raise appliances in the garage on blocks or platforms where possible',
                    'Test your sump pump if you have one, and get a battery backup',
                    'Check weatherstripping at the bottom of garage and exterior doors',
                    'Make a list of important phone numbers, including (650) 822-6798 for water damage help',
                    'Know where your main water shutoff and electrical panel are',
                    'Read through your insurance policy and ask your agent about flood coverage',
                    'Take photos of your home and belongings for your records',
                ],
            ],
            [
                'h2' => 'Sandbags and Flood Barriers',
            ],
            [
                'p' => 'Sandbags work best when placed before water arrives. The city has offered sandbags behind Fire Station 51 at 555 El Camino Real; check the City of San Bruno\'s website before a storm for current locations and availability.',
            ],
            [
                'p' => 'How to place sandbags well:',
            ],
            [
                'ul' => [
                    'Fill bags about halfway so they lie flat',
                    'Place them in a row across doorways and garage doors, overlapping the ends',
                    'Stack in a pyramid if you need more height',
                    'Press each bag down firmly so there are no gaps',
                    'Put plastic sheeting behind the bags for a better seal',
                ],
            ],
            [
                'p' => 'Sandbags slow water down; they do not make a home waterproof. Keep valuables up high anyway.',
            ],
            [
                'h2' => 'When a Storm Warning Is Issued',
            ],
            [
                'ul' => [
                    'Check tide times along with the rain forecast; heavy rain at high tide is the highest risk',
                    'Move cars to higher ground if your street floods',
                    'Move belongings off ground floors and garage floors',
                    'Place sandbags at doors and garage openings',
                    'Charge phones and keep flashlights ready',
                    'Sign up for San Mateo County emergency alerts',
                ],
            ],
            [
                'h2' => 'During the Storm',
            ],
            [
                'ul' => [
                    'Stay out of floodwater; it can hide hazards and carries bacteria',
                    'Do not drive through flooded streets',
                    'If water starts entering the house, turn off power to affected areas only if you can reach the panel without standing in water',
                    'Unplug electronics on lower floors if it is safe',
                    'Avoid using sinks, toilets and washing machines if drains are backing up',
                    'Call 911 if you are in danger',
                ],
            ],
            [
                'h2' => 'After the Water Goes Down',
            ],
            [
                'p' => 'The first day after a flood matters most. Here is what to do:',
            ],
            [
                'ul' => [
                    'Wait until it is safe to enter, and keep power off in wet areas',
                    'Photograph and video everything before cleanup starts',
                    'Call (650) 822-6798 to start extraction and drying',
                    'Wear boots and gloves; floodwater is contaminated',
                    'Throw away food, medicine and cosmetics that touched floodwater',
                    'Do not use a household vacuum on water',
                    'Keep a record of everything you throw away',
                    'Contact your insurance company to start a claim',
                ],
            ],
            [
                'h2' => 'Why Floodwater Cleanup Is Different',
            ],
            [
                'p' => [
                    'text' => 'Water from outside is classified as Category 3, or black water. It can carry sewage, chemicals and bacteria. That means carpet, pad, upholstered furniture and drywall it touched usually need to be removed, and all surfaces need to be cleaned and disinfected before drying. Simply drying things out is not enough. More details are on the storm and flood damage restoration page.',
                    'links' => [
                        [
                            'anchor' => 'storm and flood damage restoration',
                            'href' => '/storm-flood-water-damage',
                            'pos' => 337,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Garages Take the Hit First',
            ],
            [
                'p' => [
                    'text' => 'In Belle Air and other low areas, garages are usually the first place water enters. Many hold water heaters, washers, dryers and stored belongings. After a flood, have gas appliances checked before using them, and dry the garage fully before putting things back. See flooded garage cleanup.',
                    'links' => [
                        [
                            'anchor' => 'flooded garage cleanup',
                            'href' => '/garage-in-law-unit-flooding',
                            'pos' => 290,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'Where can I get sandbags in San Bruno?',
                    'a' => [
                        'The city has offered sandbags behind Fire Station 51 at 555 El Camino Real. Check the city\'s website for current details before a storm.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does homeowners insurance cover flooding in Belle Air?',
                    'a' => [
                        'Standard homeowners policies usually exclude outside flooding. Flood coverage is typically a separate policy. Ask your agent.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'When is flooding most likely?',
                    'a' => [
                        'During heavy winter storms that line up with high tides, usually between November and March.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How soon should cleanup start?',
                    'a' => [
                        'As soon as it is safe. Mold can start within 24 to 72 hours, and contaminated water spreads bacteria the longer it sits.',
                    ],
                ],
            ],
            [
                'h2' => 'Need Help After a Storm?',
            ],
            [
                'p' => 'If storm water got into your Belle Air home, call (650) 822-6798. A crew is dispatched immediately to pump out water, clean and disinfect, and dry everything properly. Learn more about flood damage restoration in San Bruno.',
            ],
        ],
        'crumb' => 'Belle Air Storm Flood Checklist',
    ],
    '/resources/old-pipe-warning-signs-san-bruno' => [
        'type' => 'blog',
        'kind' => 'blog',
        'h1' => 'Warning Signs of Pipe Failure in 1950s San Bruno Homes',
        'meta' => [
            'title' => 'Pipe Leak Warning Signs in 1950s San Bruno Homes',
            'description' => 'Learn the warning signs of failing galvanized and cast iron pipes in older San Bruno homes. Burst pipe? Call (650) 822-6798 24/7.',
        ],
        'blocks' => [
            [
                'p' => 'The typical San Bruno house was built in the late 1950s, and more than half of the city\'s homes date from the 1940s through the 1960s. Many still have some of their original plumbing. Those pipes have done their job for decades, but they do not last forever. This guide covers the warning signs that pipes in an older San Bruno home may be close to failing, and what to do before a small problem turns into a burst pipe.',
            ],
            [
                'h2' => 'How do you know if 1950s pipes in a San Bruno home are failing?',
            ],
            [
                'p' => 'Look for low water pressure, rusty or discolored water, frequent small leaks, stains on walls or ceilings, a rising water bill, and noisy or banging pipes.',
            ],
            [
                'p' => 'Pipe failure usually gives warnings before it becomes an emergency. The trouble is that most of these signs are easy to ignore or blame on something else. If you notice two or more of them at the same time, it is worth having a plumber take a look.',
            ],
            [
                'h2' => 'What Kind of Pipes Does Your Home Have?',
            ],
            [
                'h3' => 'Galvanized Steel',
            ],
            [
                'p' => 'Galvanized steel was the standard for water supply lines in homes built before the 1960s. It is steel coated with zinc to slow rust. Over 50 to 70 years, the coating wears away, the steel rusts from the inside, and the pipe narrows and weakens. Galvanized pipes are dull gray, and a magnet will stick to them.',
            ],
            [
                'h3' => 'Copper',
            ],
            [
                'p' => 'Copper became common from the 1960s onward. It lasts longer than galvanized but can develop pinhole leaks, especially near fittings or where water is more aggressive. Copper is reddish-brown and a magnet will not stick.',
            ],
            [
                'h3' => 'Cast Iron Drain Lines',
            ],
            [
                'p' => 'Many older homes have cast iron drain and waste lines. They are heavy and durable but crack and corrode over time, especially at the bottom of horizontal runs.',
            ],
            [
                'h3' => 'Clay Sewer Laterals',
            ],
            [
                'p' => 'The pipe from the house to the city sewer is often clay in older homes. Roots get into the joints, and the pipe cracks or shifts.',
            ],
            [
                'h3' => 'Mixed Systems',
            ],
            [
                'p' => 'Many San Bruno homes have a mix: original galvanized in some places, copper or PEX where repairs were made. Where different metals meet, corrosion can speed up.',
            ],
            [
                'h2' => 'Ten Warning Signs Your Pipes Are Failing',
            ],
            [
                'ul' => [
                    'Low water pressure in several fixtures, especially on the hot side',
                    'Brown, yellow or rusty water when you first turn on a tap',
                    'Small leaks that keep coming back in different places',
                    'Water stains or bubbling paint on walls and ceilings',
                    'A musty smell from cabinets, closets or the crawl space',
                    'A water bill that rises with no change in use',
                    'The sound of running water when everything is off',
                    'Banging, rattling or whistling pipes',
                    'Visible rust or white crust on exposed pipes in the garage or crawl space',
                    'Slow drains or gurgling in several fixtures at once',
                ],
            ],
            [
                'h2' => 'Where to Look in Your Home',
            ],
            [
                'h3' => 'The Crawl Space',
            ],
            [
                'p' => 'If your home is raised, the crawl space is where most supply and drain lines run. Look with a flashlight for rust, drips, damp soil and white mineral buildup on fittings.',
            ],
            [
                'h3' => 'The Garage',
            ],
            [
                'p' => 'The main water line often enters through the garage, along with the water heater connections. Look for rust and moisture around valves and fittings.',
            ],
            [
                'h3' => 'Under Sinks',
            ],
            [
                'p' => 'Check under kitchen and bathroom sinks for drips, stains and swollen cabinet bottoms.',
            ],
            [
                'h3' => 'Around the Water Heater',
            ],
            [
                'p' => 'Corroded fittings, rust at the base of the tank, or water in the drain pan are warning signs.',
            ],
            [
                'h3' => 'The Water Meter',
            ],
            [
                'p' => 'Turn off everything in the house and watch the meter for 30 to 60 minutes. If it moves, water is leaking somewhere.',
            ],
            [
                'h2' => 'Repair or Repipe?',
            ],
            [
                'p' => 'If you have one leak in an otherwise healthy system, a spot repair may be fine. If you have repeated leaks, rusty water and low pressure, a plumber may recommend repiping the house. That decision depends on your plumbing, budget and plans for the home. A few questions to ask a plumber:',
            ],
            [
                'ul' => [
                    'How much of the original galvanized is still in the house?',
                    'What is the condition of the main line from the meter?',
                    'Would replacing just the worst sections make sense for now?',
                    'What material would you use, and why?',
                    'Is the sewer lateral in good shape too?',
                ],
            ],
            [
                'h2' => 'What Happens When an Old Pipe Bursts',
            ],
            [
                'p' => 'When a weak pipe finally fails, it can release several gallons per minute until the water is shut off. In a crawl space, water soaks the soil and framing. Inside a wall, it soaks insulation and drywall. Above a ceiling, it brings drywall down. Fast action limits the damage:',
            ],
            [
                'ul' => [
                    'Shut off the main water valve',
                    'Turn off power to wet areas if it is safe',
                    'Move belongings out of the way',
                    'Take photos',
                    'Call (650) 822-6798 for extraction and drying',
                ],
            ],
            [
                'p' => [
                    'text' => 'See what happens next on the burst pipe water damage page.',
                    'links' => [
                        [
                            'anchor' => 'burst pipe water damage',
                            'href' => '/burst-pipe-water-damage',
                            'pos' => 58,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Hidden Leaks Under Floors',
            ],
            [
                'p' => [
                    'text' => 'Some older homes have supply lines in or under concrete slabs. Leaks there show up as warm spots on the floor, cracked tile or cupping hardwood. See the slab leak and hidden leak page.',
                    'links' => [
                        [
                            'anchor' => 'slab leak and hidden leak',
                            'href' => '/slab-leak-hidden-leak-water-damage',
                            'pos' => 184,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'How long do galvanized pipes last?',
                    'a' => [
                        'Typically 40 to 70 years, depending on water quality and installation. Many in San Bruno are at or past that range.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is rusty water dangerous?',
                    'a' => [
                        'Rust itself is mainly a sign of corroding pipes. If you have concerns about water quality, talk to a plumber and check with your water provider.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Should I replace galvanized pipes before selling?',
                    'a' => [
                        'It depends on their condition and your plans. Some buyers and inspectors flag galvanized pipes, so many sellers get a plumber\'s evaluation first.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Does insurance cover a burst pipe?',
                    'a' => [
                        'Sudden bursts are often covered. Long-term leaks and the cost of replacing old pipes are often excluded. Check your policy.',
                    ],
                ],
            ],
            [
                'h2' => 'Had a Pipe Burst Already?',
            ],
            [
                'p' => 'If an old pipe has already failed in your San Bruno home, call (650) 822-6798. A crew is dispatched immediately for extraction and drying. Learn more about burst pipe water damage in San Bruno.',
            ],
        ],
        'crumb' => 'Warning Signs of Pipe Failure',
    ],
    '/resources/peninsula-fog-mold-prevention' => [
        'type' => 'blog',
        'kind' => 'blog',
        'h1' => 'How Peninsula Fog Leads to Mold and How to Prevent It',
        'meta' => [
            'title' => 'Fog and Mold: Moisture Control for San Bruno & Pacifica Homes',
            'description' => 'How Peninsula fog leads to indoor mold in San Bruno and Pacifica homes, and simple ways to prevent it. Mold help: (650) 822-6798.',
        ],
        'blocks' => [
            [
                'p' => 'If you live in the foggier parts of San Bruno, Pacifica, South San Francisco or Daly City, you already know the feeling: cool, damp air that hangs around for days, windows that fog up on the inside, closets that smell a little musty. That moisture is part of life on the Peninsula, and it is also one of the main reasons mold shows up in local homes. This guide explains how fog contributes to indoor mold and what you can do about it.',
            ],
            [
                'h2' => 'Does coastal fog cause mold inside San Bruno and Pacifica homes?',
            ],
            [
                'p' => 'Fog alone rarely causes mold, but it keeps indoor humidity high. When humid air meets cold walls, windows or crawl spaces, condensation forms and mold can grow.',
            ],
            [
                'p' => 'Mold needs three things: moisture, something to eat such as drywall paper, wood or dust, and time. Fog provides a steady supply of moisture. In the foggy northern and western parts of San Bruno, and almost everywhere in Pacifica, outdoor humidity stays high for much of the year. That humid air gets inside through vents, open windows, doors and crawl spaces. When it touches a surface colder than the air, such as an exterior wall in a closet or a single-pane window, it condenses into water. Do that day after day, and you have mold.',
            ],
            [
                'h2' => 'Where Fog-Related Mold Shows Up',
            ],
            [
                'h3' => 'Closets on Exterior Walls',
            ],
            [
                'p' => 'Closets are closed, dark and often against cold outside walls. Clothes and boxes block airflow. Mold commonly shows up on the back wall, behind hanging clothes, and on shoes and bags.',
            ],
            [
                'h3' => 'Window Sills and Frames',
            ],
            [
                'p' => 'Condensation on windows runs down onto sills and frames, especially older aluminum or single-pane windows.',
            ],
            [
                'h3' => 'Bathrooms',
            ],
            [
                'p' => 'Showers add moisture to air that is already humid. Without a good fan, ceilings and corners grow mold.',
            ],
            [
                'h3' => 'Behind Furniture',
            ],
            [
                'p' => 'Furniture pushed tight against exterior walls traps cool, damp air behind it.',
            ],
            [
                'h3' => 'Crawl Spaces',
            ],
            [
                'p' => 'Vents let marine air under the house, and the soil holds moisture. Joists and subfloor can grow mold even without a leak.',
            ],
            [
                'h3' => 'Garages and Lower Levels',
            ],
            [
                'p' => 'Unheated garages and rooms built into hillsides stay cool and damp, making them prime spots for mold.',
            ],
            [
                'h2' => 'Ideal Indoor Humidity on the Peninsula',
            ],
            [
                'p' => 'Most homes do best with indoor relative humidity between about 30 and 50 percent. Above 60 percent for long stretches, mold growth becomes much more likely. An inexpensive digital hygrometer from a hardware store tells you where your home stands. Check a few rooms, including a closet and a bathroom.',
            ],
            [
                'h2' => 'Ten Ways to Prevent Fog-Related Mold',
            ],
            [
                'ul' => [
                    'Run bathroom fans during showers and for at least 30 minutes after',
                    'Use a kitchen range hood that vents outside when cooking',
                    'Run a dehumidifier in closets, lower levels and rooms that feel damp, and empty or drain it regularly',
                    'Keep furniture a few inches away from exterior walls',
                    'Leave closet doors open when you can, and do not overpack closets',
                    'Wipe condensation off windows in the morning',
                    'Keep the home gently heated in winter; cold rooms collect more condensation',
                    'Check the crawl space for moisture and make sure vents and vapor barriers are in good shape',
                    'Fix leaks right away and dry wet areas within 24 hours',
                    'Avoid drying laundry indoors without ventilation',
                ],
            ],
            [
                'h2' => 'Dehumidifiers: What to Know',
            ],
            [
                'p' => 'A dehumidifier is one of the best tools for foggy homes. A few tips:',
            ],
            [
                'ul' => [
                    'Choose a size rated for the room or level you want to dry',
                    'Set it to around 45 to 50 percent humidity',
                    'Use a continuous drain hose if possible so it does not shut off when full',
                    'Clean the filter regularly',
                    'Place it where air can circulate, not tight against a wall',
                ],
            ],
            [
                'h2' => 'When Water Damage and Fog Combine',
            ],
            [
                'p' => [
                    'text' => 'Fog alone usually causes surface mold that can be managed. The bigger problem comes when there is also a leak, a flood or storm water. Wet materials in humid coastal air dry very slowly. That is why water damage on the Peninsula has to be dried mechanically with dehumidifiers and checked with moisture meters, not left to air dry. Learn more on the structural drying page.',
                    'links' => [
                        [
                            'anchor' => 'structural drying',
                            'href' => '/structural-drying',
                            'pos' => 373,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'When to Call for Mold Remediation',
            ],
            [
                'p' => 'Small spots of surface mold on a window sill or tile grout can often be cleaned by a homeowner. Call for help when:',
            ],
            [
                'ul' => [
                    'Mold covers more than a small patch',
                    'Mold keeps coming back after cleaning',
                    'There is a musty smell but you cannot find the source',
                    'Mold appears after a leak, flood or sewage backup',
                    'Someone in the home has asthma, allergies or a weak immune system',
                ],
            ],
            [
                'p' => [
                    'text' => 'See mold remediation for how the process works.',
                    'links' => [
                        [
                            'anchor' => 'mold remediation',
                            'href' => '/mold-remediation',
                            'pos' => 21,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Pacifica Homes Face Extra Challenges',
            ],
            [
                'p' => [
                    'text' => 'Pacifica sits right on the ocean, so humidity is high almost all year. Homes there benefit from running dehumidifiers more often and from checking crawl spaces after every major storm. See water damage restoration in Pacifica.',
                    'links' => [
                        [
                            'anchor' => 'Pacifica',
                            'href' => '/pacifica-ca',
                            'pos' => 226,
                        ],
                    ],
                ],
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'Why do my windows fog up on the inside?',
                    'a' => [
                        'Warm, humid indoor air meets the cold glass and condenses. Better ventilation and lower indoor humidity reduce it.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Can I just bleach mold?',
                    'a' => [
                        'Bleach can lighten surface mold on hard surfaces but does not fix the moisture problem or reach mold inside porous materials.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Should I close crawl space vents?',
                    'a' => [
                        'It depends on your home. Some crawl spaces do better sealed and dehumidified. Ask a professional before making changes.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'How fast can mold grow after a leak?',
                    'a' => [
                        'Within 24 to 72 hours on wet materials, faster in humid coastal air.',
                    ],
                ],
            ],
            [
                'h2' => 'Need Help With Mold or Moisture?',
            ],
            [
                'p' => 'If you have mold after a leak or water damage, call (650) 822-6798. A crew is dispatched immediately to find the moisture, contain the mold and dry everything out. Learn more about mold remediation in San Bruno.',
            ],
        ],
        'crumb' => 'Peninsula Fog and Mold',
    ],
    '/resources/water-damage-restoration-cost-san-bruno' => [
        'type' => 'guide',
        'kind' => 'cost',
        'h1' => 'How Much Does Water Damage Restoration Cost in San Bruno?',
        'meta' => [
            'title' => 'Water Damage Restoration Cost in San Bruno: Ranges & Factors',
            'description' => 'What affects water damage restoration cost in San Bruno, CA, with rough price ranges by job type. Get a clear scope: (650) 822-6798.',
        ],
        'blocks' => [
            [
                'p' => 'When water gets into your home, one of the first questions is how much it is going to cost. The honest answer is that it depends on a lot of things: how much area is wet, what kind of water it is, how long it sat, and what has to be removed and rebuilt. This guide breaks down the main cost factors and gives rough ranges so you know what to expect before you call.',
            ],
            [
                'h2' => 'What affects water damage restoration cost in San Bruno?',
            ],
            [
                'p' => 'The biggest factors are the size of the wet area, the water category, how long it sat, the materials affected, the number of drying days, and whether rebuilding is needed.',
            ],
            [
                'p' => 'Every job is different, which is why a written scope after an on-site inspection is the only way to get a real number for your home. Still, understanding what drives the price helps you make sense of the scope and plan ahead.',
            ],
            [
                'h2' => 'The Main Cost Factors',
            ],
            [
                'h3' => 'Size of the Affected Area',
            ],
            [
                'p' => 'More square footage means more extraction, more equipment and more materials to dry or replace. A single bathroom costs far less than a whole floor.',
            ],
            [
                'h3' => 'Water Category',
            ],
            [
                'p' => 'Clean water from a supply line is the least expensive to handle. Gray water from appliances costs more because it needs cleaning and sanitizing. Black water, including sewage and outside floodwater, costs the most because porous materials must be removed and everything disinfected.',
            ],
            [
                'h3' => 'How Long the Water Sat',
            ],
            [
                'p' => 'Water caught within hours usually means more materials can be dried and saved. Water left for days soaks deeper, can turn into Category 3, and may lead to mold.',
            ],
            [
                'h3' => 'Materials Affected',
            ],
            [
                'p' => 'Carpet and pad, hardwood, drywall, plaster, cabinets and insulation all dry and repair differently. Hardwood and cabinets cost more to dry or replace than carpet pad.',
            ],
            [
                'h3' => 'Where the Water Went',
            ],
            [
                'p' => 'Crawl spaces, wall cavities, ceilings and multiple floors take more work to dry than a single open room.',
            ],
            [
                'h3' => 'Drying Time',
            ],
            [
                'p' => 'Equipment is usually billed per day. In San Bruno\'s foggy, humid climate, drying can take a little longer than in drier inland areas.',
            ],
            [
                'h3' => 'Rebuild Work',
            ],
            [
                'p' => 'Mitigation, meaning extraction, removal and drying, is one part of the cost. Putting back drywall, flooring, cabinets and paint is a separate part that can equal or exceed it.',
            ],
            [
                'h2' => 'Rough Cost Ranges in the San Bruno Area',
            ],
            [
                'p' => 'The ranges below are rough estimates for mitigation work only, before rebuild, and are meant to help you plan. Your actual cost depends on the factors above and is confirmed in a written scope.',
            ],
            [
                'h3' => 'Small Clean Water Leak (One Room)',
            ],
            [
                'p' => 'Often somewhere between $1,500 and $4,000 for extraction and drying.',
            ],
            [
                'h3' => 'Larger Clean Water Loss (Several Rooms)',
            ],
            [
                'p' => 'Often between $4,000 and $10,000, depending on area and materials.',
            ],
            [
                'h3' => 'Crawl Space Water Removal and Drying',
            ],
            [
                'p' => 'Often between $2,000 and $7,000, depending on how much water and how long it sat.',
            ],
            [
                'h3' => 'Sewage Backup Cleanup',
            ],
            [
                'p' => 'Often between $3,000 and $12,000 or more, because contaminated materials must be removed and everything disinfected.',
            ],
            [
                'h3' => 'Storm or Flood Water in Living Areas',
            ],
            [
                'p' => 'Often between $5,000 and $15,000 or more for mitigation, depending on depth and how many rooms are affected.',
            ],
            [
                'h3' => 'Mold Remediation',
            ],
            [
                'p' => 'Small contained areas often run between $1,500 and $5,000. Larger or hidden mold can cost significantly more.',
            ],
            [
                'p' => 'Rebuild work such as new drywall, flooring and cabinets is extra and varies widely with your finishes.',
            ],
            [
                'h2' => 'Mitigation vs Restoration: Two Parts of the Bill',
            ],
            [
                'p' => 'It helps to think of a water damage job in two phases:',
            ],
            [
                'ul' => [
                    'Mitigation: emergency response, extraction, removal of wet materials, drying and antimicrobial treatment',
                    'Restoration: repairs such as drywall, paint, flooring, cabinets and trim',
                ],
            ],
            [
                'p' => 'Insurance companies often look at these separately. Mitigation happens right away; restoration comes after everything is dry.',
            ],
            [
                'h2' => 'Will Insurance Pay?',
            ],
            [
                'p' => 'Most homeowners policies cover sudden and accidental water damage, such as a burst pipe or failed water heater, minus your deductible. Common exclusions include:',
            ],
            [
                'ul' => [
                    'Outside flooding, which usually requires separate flood coverage',
                    'Sewer backup, unless you have a specific endorsement',
                    'Long-term leaks and maintenance issues',
                    'Mold, except in some cases when it results from a covered loss',
                ],
            ],
            [
                'p' => 'Every policy is different. Good documentation, including photos, daily moisture readings and a detailed scope, makes the claim process smoother.',
            ],
            [
                'h2' => 'How to Keep Costs Down',
            ],
            [
                'ul' => [
                    'Act fast: shut off the water and call right away',
                    'Move belongings out of wet areas to reduce contents damage',
                    'Do not wait to see if it dries on its own; hidden moisture leads to mold',
                    'Ask what can be dried and saved instead of replaced',
                    'Keep receipts for any emergency purchases, such as fans or hotel stays',
                    'Fix the source so the same problem does not happen again',
                ],
            ],
            [
                'h2' => 'Why Cheap Is Not Always Cheaper',
            ],
            [
                'p' => 'A lower quote that skips moisture readings or leaves equipment for too few days can end up costing more if mold appears later or materials fail. Ask how drying will be measured and how the crew will decide when the job is done.',
            ],
            [
                'h2' => 'Frequently Asked Questions',
            ],
            [
                'faq' => [
                    'q' => 'Do I pay for the inspection?',
                    'a' => [
                        'Ask when you call. Policies vary, and you should know before anyone arrives.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Why is sewage cleanup so much more expensive?',
                    'a' => [
                        'Sewage is Category 3 water. Porous materials must be removed, everything must be disinfected, and workers need full protective gear.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Is drying equipment billed per day?',
                    'a' => [
                        'Usually, yes. Air movers and dehumidifiers are typically charged per unit per day until drying is complete.',
                    ],
                ],
            ],
            [
                'faq' => [
                    'q' => 'Will I get a written estimate?',
                    'a' => [
                        'You get a written scope before any major removal or rebuild work begins.',
                    ],
                ],
            ],
            [
                'h2' => 'Get a Clear Scope for Your Home',
            ],
            [
                'p' => [
                    'text' => 'The fastest way to know what your water damage will cost is an on-site inspection. Call (650) 822-6798 and a crew is dispatched immediately to stop the damage, measure the moisture and give you a clear plan. Learn more about water damage restoration in San Bruno.',
                    'links' => [
                        [
                            'anchor' => 'San Bruno',
                            'href' => '/',
                            'pos' => 263,
                        ],
                    ],
                ],
            ],
        ],
        'crumb' => 'Water Damage Restoration Cost',
    ],
];
