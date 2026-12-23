<?php

/*
 * Page content of expersysone.com, expressed as editable blocks.
 * A word wrapped in *stars* in a title is highlighted on the site.
 */

$block = fn (string $type, array $data): array => ['type' => $type, 'data' => $data];
$media = fn (?string $file): ?string => $file ? 'media/'.$file : null;
$item = fn (string $icon, string $title, ?string $text = null, ?string $url = null): array => compact('icon', 'title', 'text', 'url');
$slide = fn (string $label, string $file): array => ['label' => $label, 'media' => 'media/'.$file];
$contactCta = fn (string $title, string $text): array => $block('cta', [
    'title' => $title, 'text' => $text, 'button_label' => 'Contact Us', 'button_url' => '/contact-us',
]);

$products = [
    [
        'name' => 'SpotLight TMS', 'accent' => 'amber', 'url' => '/spotlight-tms',
        'text' => "You're cinema manager or projectionist are in the Spotlight with the TMS solution that is intuitive and informative to guide your hardware operations in the cinema.",
        'slides' => [
            $slide('Overview', 'shot-tms-scheduler.mp4'),
            $slide('Schedule', 'shot-tms-session.mp4'),
            $slide('Dashboard', 'shot-tms-screens.webp'),
            $slide('Macros', 'shot-tms-macros.webp'),
            $slide('Library', 'shot-tms-library.mp4'),
        ],
    ],
    [
        'name' => 'Power Control', 'accent' => 'green', 'url' => '/power-control-pdu',
        'text' => 'Built-In and included in SpotLight TMS, can be extended from just shutdown, standby or full power control to outlet controls with our PDU Hardware for devices.',
        'slides' => [
            $slide('Power Control', 'shot-power-control.webp'),
            $slide('Schedule Jobs', 'shot-power-jobs.webp'),
        ],
    ],
    [
        'name' => 'Sentinel NOC', 'accent' => 'cyan', 'url' => '/sentinel-noc',
        'text' => 'Expersys Sentinel is the intelligent NOC platform designed to give you total visibility and control over your cinema operations. From proactive maintenance to real-time alerts and detailed asset reporting, Sentinel empowers your teams to predict issues, reduce downtime.',
        'slides' => [
            $slide('Dashboard', 'shot-noc-dashboard.webp'),
            $slide('Planner', 'shot-noc-planner.webp'),
            $slide('Playlist Builder', 'shot-noc-builder.webp'),
            $slide('Playback', 'shot-noc-playback.webp'),
            $slide('Transfer Content', 'shot-noc-transfer.webp'),
        ],
    ],
    [
        'name' => 'MediaCore CMS', 'accent' => 'violet', 'url' => '/mediacore-cms',
        'text' => 'Expersys MediaCore CMS is the intelligent content management platform for cinemas of any size. From centralized ingest and scheduling to playlist automation and secure KDM handling, MediaCore empowers your team to manage every aspect of content workflows with confidence and precision.',
        'slides' => [
            $slide('CPLs', 'shot-cms-cpls.webp'),
            $slide('SPLs', 'shot-cms-spls.webp'),
            $slide('KDMs', 'shot-cms-kdms.webp'),
        ],
    ],
];

return [
    'home' => [
        'title' => 'Home',
        'accent' => 'blue',
        'meta_description' => 'ExpersysOne: an eco-system that drives your cinemas. SpotLight TMS, Power Control, Sentinel NOC and MediaCore CMS.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'ExpersysOne',
                'title' => 'An Eco-System that drives your *cinemas*',
                'text' => 'Expersys TMS is designed for autonomous and intuitive management of cinema systems in a theatre.',
                'media' => $media('shot-tms-alerts.mp4'),
                'primary_label' => 'Explore the ecosystem', 'primary_url' => '#ecosystem',
                'secondary_label' => 'Contact Us', 'secondary_url' => '/contact-us',
            ]),
            $block('showcase', ['title' => 'The ExpersysOne *Ecosystem*', 'products' => $products]),
            $block('cards', [
                'title' => 'Why *ExpersysOne*', 'columns' => '3',
                'items' => [
                    $item('layers', 'Unified Platform', 'Everything works together seamlessly.'),
                    $item('expand', 'Scalable', 'From indie halls to national circuits, we grow with you.'),
                    $item('bot', 'Automated', 'Reduce manual tasks and human error.'),
                    $item('bolt', 'Energy Saving', 'Save up to 37% in power costs with intelligent control.'),
                    $item('chart', 'Real-Time Insights', 'Know what’s happening at every screen, anytime.'),
                    $item('leaf', 'Care for Your Planet and Your Budget', "Using Expersys PDU with Spotlight TMS, you can automate power cycles across your cinema's AV equipment."),
                ],
            ]),
            $block('cards', [
                'title' => 'Why *Choose Us*', 'columns' => '3',
                'items' => [
                    $item('wrench', 'Installation & Support', 'We provide comprehensive installation and support services for our clients.'),
                    $item('message', 'Listen to Feedback', 'We listen to customers feedbacks, this is one of the drivers towards system updates.'),
                    $item('server', 'Managed Services', 'Hardware bundles, PDU provisioning, and on-call engineers.'),
                ],
            ]),
            $block('cards', [
                'title' => 'A complete ecosystem to run your *theaters*',
                'intro' => 'Including powerful tools like Playlist Builder, Planner, Schedule, and Smart Ads to streamline operations, engage audiences, and maximize performance — all in one unified platform.',
                'columns' => '4',
                'items' => [
                    $item('list', 'PlayList Builder'),
                    $item('note', 'Planner'),
                    $item('calendar', 'Schedule'),
                    $item('megaphone', 'Smart Ads'),
                ],
            ]),
            $block('logos', [
                'title' => 'Works with the technology in your booth',
                'logos' => [
                    ['name' => 'IMAX', 'image' => $media('IMAX-logo.png')],
                    ['name' => 'QSC', 'image' => $media('635f6b84f2d58-qsc.jpg.webp')],
                    ['name' => 'Barco', 'image' => $media('Barco-Logo.png')],
                    ['name' => 'Dolby', 'image' => $media('dolby-new5631.png')],
                    ['name' => 'Integ', 'image' => $media('63760bfed4abc-integ.jpg.webp')],
                ],
            ]),
            $block('contact', ['title' => 'Send Us A *Message*', 'show_map' => false]),
        ],
    ],

    'about-expersysone' => [
        'title' => 'About ExpersysOne',
        'accent' => 'blue',
        'meta_description' => 'About ExpersysOne: one ecosystem, total control over your cinema operations.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'About ExpersysOne',
                'title' => 'One Ecosystem. *Total Control.*',
                'text' => 'ExpersysOne is the unified software suite that empowers cinema operators to monitor, automate, and optimize every aspect of their cinema operations. Built to work seamlessly together, our intelligent ecosystem combines Expersys Spotlight TMS, Expersys Sentinel NOC, and Expersys MediaCore CMS into one powerful platform that transforms how cinemas deliver exceptional movie experiences.',
                'media' => $media('art-ecosystem.svg'),
            ]),
            $block('cards', [
                'title' => 'How It *Works*', 'columns' => '2',
                'items' => [
                    $item('monitor', 'System Requirements', 'At the heart of each auditorium, Expersys Spotlight TMS manages show scheduling, playlist playback, macro automation, and power control. From the first trailer to the final frame, Spotlight TMS ensures flawless show delivery, automatically starting and stopping equipment while synchronizing with the rest of your network.'),
                    $item('database', 'Intelligent Content Management with MediaCore CMS', 'Expersys MediaCore CMS simplifies ingesting, scheduling, and distributing content across every site. Automate content transfers, manage KDMs, and build playlists centrally, ensuring each screen always has the right content ready to go. From blockbusters to preshows, MediaCore keeps your library organized and synchronized.'),
                    $item('globe', 'Central Oversight with Sentinel NOC', 'Expersys Sentinel NOC provides a real-time command center view of all your cinema locations. Monitor playback status, device health, power usage, and critical alerts across your entire circuit. With predictive maintenance, inventory tracking, and issue logging, Sentinel NOC empowers your teams to act proactively, reducing downtime and optimizing performance.'),
                    $item('refresh', 'Seamless Integration and Automation', 'All three modules work hand in hand through a shared platform architecture. When a schedule is created in Spotlight TMS, MediaCore CMS automatically transfers the necessary content and KDMs, while Sentinel NOC monitors device readiness and playback execution. Power controls are scheduled intelligently to save energy and extend equipment lifespan.'),
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-possibilities.svg'),
                'title' => 'One Ecosystem. *Endless Possibilities.*',
                'text' => 'Whether you operate a single-screen theatre or a national circuit, ExpersysOne provides the tools you need to deliver consistent, high-quality experiences while maximizing operational efficiency. Experience the power of unified cinema management today.',
            ]),
            $block('cards', [
                'columns' => '3',
                'items' => [
                    $item('bot', 'Full Automation', 'From content ingest to playback and power management, everything is synchronized automatically.'),
                    $item('eye', 'Real-Time Visibility', 'Monitor every screen, device, and process from a single dashboard.'),
                    $item('bolt', 'Faster Operations', 'Eliminate manual tasks and reduce human error with intelligent workflows.'),
                    $item('leaf', 'Energy Savings', 'Automated power control reduces energy consumption and costs.'),
                    $item('chart', 'Data-Driven Decisions', 'Access comprehensive reporting and analytics to optimize performance.'),
                    $item('expand', 'Future-Ready Architecture', 'Built to scale with your business and adapt to evolving technologies.'),
                ],
            ]),
            $contactCta('Experience unified *cinema management*', 'Talk to our team about your theatre or circuit.'),
        ],
    ],

    'spotlight-tms' => [
        'title' => 'SpotLight TMS',
        'accent' => 'amber',
        'meta_description' => 'Expersys Spotlight TMS: the next generation of theatre management. Automate your cinema operations with confidence.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'The Next Generation of Theatre Management',
                'title' => 'SpotLight *TMS*',
                'text' => "Automate Your Cinema Operations with Confidence.\n\nExpersys Spotlight TMS is your cinema’s intelligent control hub—designed to simplify operations, reduce manual workload, and deliver a seamless show experience. From playlist creation to automated scheduling and real-time monitoring, Spotlight TMS gives you complete command of every screen from a single interface.",
                'media' => $media('shot-tms-dashboard.webp'),
                'primary_label' => 'Key features', 'primary_url' => '#features',
                'secondary_label' => 'Contact Us', 'secondary_url' => '/contact-us',
            ]),
            $block('cards', [
                'anchor' => 'features', 'title' => 'Key *Features*', 'columns' => '3',
                'items' => [
                    $item('play', 'Centralized Playback Control', 'Monitor and control playback in real time. Start, stop, and manage Show Playlists (SPL) or Composition Playlists (CPL) with just a click, including Quick Macro execution for instant automation.'),
                    $item('calendar', 'Smart Scheduling', 'Automatically import show schedules from your POS or create them manually. Expersys Spotlight TMS transfers content and playlists up to 72 hours in advance, with intuitive alerts for any scheduling issues.'),
                    $item('list', 'Playlist Builder', 'Easily create, edit, and manage SPLs. The system automatically detects CPL markers to auto-place house light macros, streamlining pre-show and feature transitions.'),
                    $item('download', 'Effortless Ingest', 'Quickly ingest content from network shares, USB drives, or eSATA devices. Transfer media to one or multiple destinations using Multiplex Ingester, and monitor transfers with clear progress tracking.'),
                    $item('key', 'KDM Manager', 'Securely manage and upload all your KDM keys—including immersive audio processor KDMs—to ensure smooth playback without interruptions.'),
                    $item('database', 'Content Library', 'Gain a comprehensive overview of server storage, content, playlists, and KDMs across your screens. Smart AI automatically identifies unused CPLs so you can delete them with confidence.'),
                    $item('bot', 'Automation & Macros', 'View, configure, and execute macros across your auditorium—everything from lighting to playback commands—saving valuable time and minimizing errors.'),
                    $item('power', 'Power Control', 'When paired with Expersys PDU, Spotlight TMS automatically powers equipment on or off according to your POS schedule, with manual overrides available anytime.'),
                    $item('bell', 'Performance & Alerts', 'Access detailed playback logs per screen, receive real-time error notifications on the dashboard, and get instant email alerts so issues never go unnoticed.'),
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-tms-console.svg'),
                'title' => 'Benefits At a *Glance*',
                'items' => [
                    ['text' => 'Reduce Human Errors through intelligent automation'],
                    ['text' => 'Save Time with easy scheduling and macros'],
                    ['text' => 'Optimize Storage with easy content management and cleaning'],
                    ['text' => 'Streamline Operations from ingest to playback'],
                    ['text' => 'Gain Full Visibility across your theatre'],
                    ['text' => 'Save Power with automated power controls'],
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-tms-control.svg'),
                'reverse' => true,
                'title' => 'Take Control of Your Cinema—*Smarter, Faster, Simpler*',
                'text' => 'Transform the way you manage your theatre with Expersys Spotlight TMS. From automated scheduling to real-time playback control, streamline every aspect of your operations and deliver an exceptional moviegoing experience.',
                'button_label' => 'Contact Us', 'button_url' => '/contact-us',
            ]),
        ],
    ],

    'sentinel-noc' => [
        'title' => 'Sentinel NOC',
        'accent' => 'cyan',
        'meta_description' => 'Expersys Sentinel: the next generation of cinema network operations. Secure, monitor, and optimize every location.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'The Next Generation of Cinema Network Operations',
                'title' => 'Sentinel *NOC*',
                'text' => "Secure, Monitor, and Optimize Every Location.\n\nExpersys Sentinel is the intelligent NOC platform designed to give you total visibility and control over your cinema operations. From proactive maintenance to real-time alerts and detailed asset reporting, Sentinel empowers your teams to predict issues, reduce downtime, and deliver a consistently flawless movie experience.",
                'media' => $media('shot-noc-dashboard.webp'),
                'primary_label' => 'Key features', 'primary_url' => '#features',
                'secondary_label' => 'Contact Us', 'secondary_url' => '/contact-us',
            ]),
            $block('cards', [
                'anchor' => 'features', 'title' => 'Key *Features*', 'columns' => '3',
                'items' => [
                    $item('map', 'Multi-Site Dashboard', 'Map View: Instantly see every cinema location with interactive pins that expand to show detailed status. Quick Status Overview: Monitor playback, storage, and device health across all your screens. Error Management: View incomplete tasks and issues in an intuitive table, with drill-down resolution tools.'),
                    $item('wrench', 'Predictive Maintenance & Lifecycle Management', 'Lamp & Light Source Analytics: Track xenon lamp and laser usage, predict replacement cycles, and schedule proactive maintenance. Maintenance Scheduler: Plan, assign, and record maintenance activities in a single interface. Issue Tracker: Log incidents, resolutions, and patterns to improve operations over time.'),
                    $item('chart', 'Comprehensive Reporting', 'Asset Reports: Export equipment details including brand, model, and serial numbers. Playback Logs: Generate exportable reports for compliance and analysis. Lamp Usage Insights: Analyze lamp performance and export summaries. Storage Health: Access SMART data for proactive disk health monitoring.'),
                    $item('bell', 'Smart Alerts & SNMP Logging', 'Device Monitoring: Log and review SNMP messages from projectors, servers, and audio processors. Proactive Notifications: Receive alerts on the dashboard, via email, and on Telegram so nothing slips through the cracks.'),
                    $item('box', 'Inventory & Spare Parts Tracking', 'Inventory Manager: Track parts inventory, movements, and consumption in real time. Forecasting: Predict spare part requirements and optimize procurement workflows.'),
                    $item('shield', 'Secure, Flexible Deployment', 'Self-Hosted Deployment: Maintain full control within your infrastructure. MFA Login: Secure user access with multi-factor authentication. Modern Platform: Runs on Debian 11+ with a responsive web interface.'),
                    $item('play', 'Playback Monitoring & Remote Control', 'Live Playback Status: Track every auditorium’s playback in real time. Take Control: Instantly intervene when assistance is needed.'),
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-noc-integration.svg'),
                'title' => 'Seamless *Integration*',
                'text' => 'Expersys Sentinel connects effortlessly with:',
                'items' => [
                    ['text' => 'Expersys Spotlight TMS for in-cinema management'],
                    ['text' => 'LMS servers and projection systems'],
                    ['text' => 'POS-driven scheduling workflows'],
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-noc-radar.svg'),
                'reverse' => true,
                'title' => 'Benefits At a *Glance*',
                'items' => [
                    ['text' => 'Reduce Downtime with predictive maintenance'],
                    ['text' => 'Increase Efficiency through automated monitoring'],
                    ['text' => 'Optimize Inventory and spare parts management'],
                    ['text' => 'Gain Complete Visibility across your circuit'],
                    ['text' => 'Empower Your Team with actionable insights'],
                ],
            ]),
            $block('cards', [
                'title' => 'Tailored for *Your Team*', 'columns' => '3',
                'items' => [
                    $item('eye', 'NOC Operators', 'Monitor all sites, triage errors, and respond proactively.'),
                    $item('wrench', 'Engineers & Technicians', 'Schedule maintenance, track issues, and optimize asset performance.'),
                    $item('users', 'Cinema Managers', 'Gain high-level insights into operational health and readiness.'),
                ],
            ]),
            $contactCta('Take Your Cinema Network to the *Next Level*', 'With Expersys Sentinel, you’re always one step ahead. Gain total visibility, predict maintenance needs, and ensure flawless operations across all your locations.'),
        ],
    ],

    'mediacore-cms' => [
        'title' => 'MediaCore CMS',
        'accent' => 'violet',
        'meta_description' => 'Expersys MediaCore CMS: the next generation of cinema content management. Plan, ingest, and deliver content seamlessly.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'The Next Generation of Cinema Content Management',
                'title' => 'MediaCore *CMS*',
                'text' => "Plan, Ingest, and Deliver Content Seamlessly.\n\nExpersys MediaCore CMS is the intelligent content management platform for cinemas of any size. From centralized ingest and scheduling to playlist automation and secure KDM handling, MediaCore empowers your team to manage every aspect of content workflows with confidence and precision.",
                'media' => $media('shot-cms-cpls.webp'),
                'primary_label' => 'Key features', 'primary_url' => '#features',
                'secondary_label' => 'Contact Us', 'secondary_url' => '/contact-us',
            ]),
            $block('cards', [
                'anchor' => 'features', 'title' => 'Key *Features*', 'columns' => '4',
                'items' => [
                    $item('calendar', 'Centralized Schedule Planner', 'Use powerful filters and templates to create show schedules across all locations. Easily link playlists to schedules and automatically push content, KDMs, and macros to each screen ahead of time.'),
                    $item('list', 'Playlist Management', 'Create, edit, and manage SPLs and templates from one intuitive interface. Transfer playlists between screens or sites effortlessly, ensuring content consistency across your circuit.'),
                    $item('upload', 'File Uploader', 'Drag and drop KDMs, VF files, and playlists directly from your desktop. MediaCore automatically distributes them to the correct servers and screens, saving time and reducing manual errors.'),
                    $item('download', 'Cross-Site Content Ingest', 'Quickly ingest content from USB drives, network storage, or eSATA devices. Use Multiplex Ingester to deliver content to one or multiple destinations at once with real-time transfer tracking.'),
                    $item('refresh', 'Dynamic Transfer Control', 'Manually trigger content transfers between MediaCore and connected TMS systems whenever needed. Ensure urgent content reaches every screen without delay.'),
                    $item('key', 'KDM Management', 'Securely manage, upload, and distribute KDM keys for all content, including immersive audio. Automated workflows ensure keys are delivered to the correct screens ahead of showtime.'),
                    $item('database', 'Content Library', 'Gain a complete overview of your servers, content, playlists, and KDMs. Use the Clean function to remove unused materials automatically, freeing up storage and reducing clutter.'),
                    $item('shield', 'Secure, Flexible Deployment', 'Deploy on your own infrastructure for complete control and data security. Multi-factor authentication ensures only authorized users can access and manage your content workflows.'),
                ],
            ]),
            $block('media_text', [
                'media' => $media('art-cms-hub.svg'),
                'title' => 'Benefits At a *Glance*',
                'items' => [
                    ['text' => 'Reduce Human Error with intelligent automation'],
                    ['text' => 'Save Time by centralizing scheduling and ingest'],
                    ['text' => 'Streamline Workflows with easy drag-and-drop uploads'],
                    ['text' => 'Gain Complete Visibility across your circuit'],
                    ['text' => 'Secure Your Content with robust access controls'],
                ],
            ]),
            $block('cards', [
                'title' => 'Tailored for *Your Team*', 'columns' => '3',
                'items' => [
                    $item('calendar', 'Content Managers', 'Plan and schedule content across all screens from one hub.'),
                    $item('eye', 'NOC Operators', 'Oversee ingest, transfers, and storage health in real time.'),
                    $item('upload', 'Technicians', 'Upload KDMs and media quickly and confidently.'),
                ],
            ]),
            $contactCta('Ready to Transform Your Cinema *Content Workflow?*', 'With Expersys MediaCore CMS, simplify content delivery, automate scheduling, and keep every screen show-ready—faster and smarter than ever before.'),
        ],
    ],

    'power-control-pdu' => [
        'title' => 'Power Control PDU',
        'accent' => 'green',
        'meta_description' => 'Expersys PDU: control, automate, and optimize your cinema power usage.',
        'blocks' => [
            $block('hero', [
                'eyebrow' => 'The Next Generation of Cinema Power Management',
                'title' => 'Power Control *PDU*',
                'text' => "Control, Automate, and Optimize Your Power Usage.\n\nExpersys PDU is an intelligent power distribution unit designed to seamlessly integrate with your TMS. From scheduled power on/off to real-time energy monitoring and secure remote control, Expersys PDU helps cinemas save energy, protect equipment, and streamline operations.",
                'media' => $media('art-pdu-unit.svg'),
                'primary_label' => 'Key features', 'primary_url' => '#features',
                'secondary_label' => 'Contact Us', 'secondary_url' => '/contact-us',
            ]),
            $block('cards', [
                'anchor' => 'features', 'title' => 'Key *Features*', 'columns' => '3',
                'items' => [
                    $item('calendar', 'Automated Power Scheduling', 'Schedule devices to power on and off automatically based on showtimes. Ensure projectors, servers, and audio racks only run when needed, reducing unnecessary power consumption.'),
                    $item('power', 'Remote Control & Manual Overrides', 'Control any outlet instantly via the web interface or TMS API commands. Manual override switches allow local control and bypass in the event of a network issue.'),
                    $item('key', 'KDM Management', 'Securely manage, upload, and distribute KDM keys for all content, including immersive audio. Automated workflows ensure keys are delivered to the correct screens ahead of showtime.'),
                    $item('bolt', 'High-Reliability Relays', 'Equipped with industrial-grade 20A and 30A relays for audio racks and projectors. Modular relay boards ensure fast, low-cost replacement if needed.'),
                    $item('layers', 'Flexible Configuration', 'Supports up to 12 controlled outlets and 2 always-on outlets. Compatible with single-phase and 3-phase inputs for any installation scenario.'),
                    $item('gauge', 'Real-Time Power Monitoring', 'Monitor amp usage on each phase, track consumption trends, and access detailed logs of power usage per device.'),
                ],
            ]),
            $block('stat', [
                'eyebrow' => 'Sustainability & Cost Savings',
                'title' => 'Care for Our Planet with *Smart Power Management*',
                'value' => '37', 'suffix' => '%',
                'highlight' => 'Based on average Malaysian TNB business electricity rates, this can save as much as RM2,400 per month per site when managing 10 auditoriums.',
                'text' => "Expersys PDU is designed to help cinemas operate more sustainably while reducing operational costs. By automatically powering down equipment such as projectors, audio processors, and amplifiers during non-operational hours, you can lower energy consumption by up to 37%.\n\nIn a typical cinema setup using equipment such as Christie CP2220 projectors, Dolby CP950 processors, and QSC DCA1622 amplifiers, automated power control avoids over 500 kWh of unnecessary energy usage per screen every month. This not only lowers your electricity bills but also extends the lifespan of critical equipment by reducing continuous standby operation.\n\nReduce your carbon footprint, protect your investment, and drive down energy costs automatically.",
            ]),
            $block('media_text', [
                'media' => $media('art-pdu-benefits.svg'),
                'title' => 'Benefits At a *Glance*',
                'items' => [
                    ['text' => 'Save Energy by powering off devices automatically'],
                    ['text' => 'Extend Equipment Lifespan through proper shutdown cycles'],
                    ['text' => 'Improve Operational Efficiency with centralized control'],
                    ['text' => 'Reduce Downtime with manual override and modular design'],
                    ['text' => 'Gain Full Visibility into energy consumption'],
                    ['text' => 'Care for the Environment by reducing your carbon footprint'],
                ],
            ]),
            $block('cards', [
                'title' => 'Tailored for *Your Team*', 'columns' => '3',
                'items' => [
                    $item('wrench', 'Technicians', 'Automate power control and reduce manual tasks.'),
                    $item('chart', 'Managers', 'Track consumption and reduce energy costs.'),
                    $item('shield', 'IT Teams', 'Secure access and integrate with TMS workflows.'),
                ],
            ]),
            $contactCta('Power Smarter. Save More. *Operate Better.*', 'With Expersys PDU, you can take full control of your cinema’s energy usage while protecting critical equipment and cutting operational costs.'),
        ],
    ],

    'pricing' => [
        'title' => 'Pricing',
        'accent' => 'blue',
        'meta_description' => 'ExpersysOne pricing: SpotLight TMS, Sentinel NOC and MediaCore CMS.',
        'blocks' => [
            $block('pricing', [
                'eyebrow' => 'Pricing',
                'title' => 'A Starting *Point*',
                'intro' => "Following list's our standard pricing, discounted prices are available subjected to total screens, locations and packages. Contact Us for more details.",
                'plans' => [
                    [
                        'name' => 'SpotLight TMS', 'accent' => 'amber',
                        'description' => 'A powerful Theatre Management System (TMS) built for modern cinema operations.',
                        'features' => [['text' => 'Automated scheduling'], ['text' => 'POS & ticketing integrations'], ['text' => 'Power control interface'], ['text' => 'Content transfer & playlist management']],
                        'highlights' => 'Mobile-Optimized | Centralized Control | Easy to Use',
                        'button_label' => 'Inquire now', 'button_url' => '/contact-us',
                    ],
                    [
                        'name' => 'Sentinel NOC', 'accent' => 'cyan',
                        'description' => 'Complete Network Operations Center (NOC) monitoring and health dashboard for multi-location cinemas.',
                        'features' => [['text' => 'Device health & temperature alerts'], ['text' => 'SNMP trap parsing'], ['text' => 'Auto-ticketing for faults'], ['text' => 'Remote reboot & diagnostics']],
                        'highlights' => 'Real-time Visibility | 24/7 Alerts | Reduced Downtime',
                        'button_label' => 'Inquire now', 'button_url' => '/contact-us',
                    ],
                    [
                        'name' => 'MediaCore CMS', 'accent' => 'violet',
                        'description' => 'The centralized Content Management System (CMS) to push content and playlist across multiple locations.',
                        'features' => [['text' => 'Trailer and preshow campaign scheduling'], ['text' => 'Custom playlists per screen or session'], ['text' => 'Upload once, deploy anywhere']],
                        'highlights' => 'Cloud or On-Premise | Efficient Bandwidth Use',
                        'button_label' => 'Inquire now', 'button_url' => '/contact-us',
                    ],
                ],
            ]),
        ],
    ],

    'contact-us' => [
        'title' => 'Contact Us',
        'accent' => 'blue',
        'meta_description' => 'Contact ExpersysOne in Puchong, Selangor, Malaysia.',
        'blocks' => [
            $block('contact', ['eyebrow' => 'Contact', 'title' => 'Contact *Us?*', 'show_map' => true]),
        ],
    ],
];
