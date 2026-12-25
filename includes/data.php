<?php
/**
 * Global Era - Dynamic Content Data Store
 *
 * All services, countries, coaching programs, blogs, events,
 * testimonials, gallery items, and FAQs are managed here.
 */

$geData = [];

// -----------------------------------------------------------------------------
// 1. IMMIGRATION SERVICES
// -----------------------------------------------------------------------------
$geData['immigration_services'] = [
    [
        'id' => 1,
        'slug' => 'canada-immigration',
        'title' => 'Canada Immigration',
        'short_description' => 'Structured guidance for Canadian permanent residency pathways including Express Entry and Provincial Nominee Programs.',
        'description' => 'Canada offers transparent, points-based and employer-supported pathways for skilled professionals, tradespeople, and families seeking permanent residency. Global Era helps you evaluate your profile against current federal and provincial criteria, organize verified credentials, and prepare complete, accurate submissions.',
        'image' => ge_image('assets/images/immigration/canada-immigration.webp', 'https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/immigration-banner.webp', 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-globe-americas',
        'official_source' => 'Immigration, Refugees and Citizenship Canada (IRCC) — canada.ca',
        'fees_processing' => 'Government processing fees, biometrics fees, and timelines are published directly by IRCC and vary by program and family composition.',
        'benefits' => [
            'Access to universal healthcare and public education for eligible residents',
            'Clear pathway from permanent residency toward Canadian citizenship',
            'Ability to live, work, and study across Canadian provinces and territories',
            'Structured family sponsorship options for eligible relatives'
        ],
        'eligibility' => [
            'Age, educational credentials (with Educational Credential Assessment where required)',
            'Skilled work experience aligned with National Occupational Classification (NOC) tiers',
            'Approved language proficiency test results (IELTS, CELPIP, or TEF Canada)',
            'Proof of settlement funds or qualifying Canadian job offer, depending on stream'
        ],
        'documents' => [
            'Valid passport and national identity documents',
            'Educational Credential Assessment (ECA) report and academic transcripts',
            'Language test scorecards (valid at time of application)',
            'Detailed employment reference letters, pay stubs, and tax records',
            'Police clearance certificates and upfront medical examination confirmation'
        ],
        'process' => [
            'Initial profile assessment and pathway mapping',
            'Language testing and Educational Credential Assessment (ECA)',
            'Express Entry or PNP profile creation and CRS optimization review',
            'Invitation to Apply (ITA) documentation verification and submission',
            'Biometrics, medicals, final decision, and landing preparation'
        ],
        'faqs' => [
            ['q' => 'What is the minimum CRS score for Canada Express Entry?', 'a' => 'IRCC conducts regular and category-based draws where cut-off scores fluctuate based on the candidate pool and draw type. Check the official IRCC draw history for current figures.'],
            ['q' => 'Do I need a job offer to apply for Canada PR?', 'a' => 'Not necessarily. Federal Skilled Worker and Canadian Experience Class candidates can qualify without a job offer if they meet program and CRS cut-off requirements.']
        ],
        'meta_title' => 'Canada Immigration Services | Global Era',
        'meta_description' => 'Explore Canada immigration pathways including Express Entry and PNP with Global Era.',
        'meta_keywords' => 'Canada immigration, Express Entry, PNP, Canada PR, Global Era'
    ],
    [
        'id' => 2,
        'slug' => 'australia-immigration',
        'title' => 'Australia Immigration',
        'short_description' => 'Guidance for Australian skilled migration subclasses (189, 190, 491) and SkillSelect EOI preparation.',
        'description' => 'Australia’s General Skilled Migration (GSM) program welcomes qualified professionals whose occupations appear on relevant skilled occupation lists. Global Era assists applicants with skills assessment coordination, Expression of Interest (EOI) preparation, and state nomination documentation.',
        'image' => ge_image('assets/images/immigration/australia-immigration.webp', 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/australia-banner.webp', 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-compass',
        'official_source' => 'Australian Department of Home Affairs — immi.homeaffairs.gov.au',
        'fees_processing' => 'Visa application charges (VAC) and indicative processing times are set by the Australian Department of Home Affairs and updated periodically.',
        'benefits' => [
            'Permanent residence rights under Subclass 189 and Subclass 190',
            'Regional provisional pathways (Subclass 491) with clear PR progression',
            'Access to Medicare for eligible permanent residents',
            'High standard of living and strong demand for skilled trades and STEM roles'
        ],
        'eligibility' => [
            'Occupation listed on the applicable Australian Skilled Occupation List',
            'Positive skills assessment from the designated assessing authority',
            'Competitive points score on the SkillSelect points test',
            'English proficiency (IELTS, PTE Academic, or equivalent) and age under 45 at invitation'
        ],
        'documents' => [
            'Valid passport and birth certificate',
            'Positive Skills Assessment outcome letter',
            'English language test results',
            'Employment verification letters, contracts, and tax/superannuation evidence',
            'Police clearances and health examination records'
        ],
        'process' => [
            'Occupation mapping and preliminary points calculation',
            'Skills assessment application with the relevant Australian authority',
            'Expression of Interest (EOI) submission in SkillSelect',
            'State/Territory nomination application (for 190/491 where applicable)',
            'Visa lodgement upon invitation and post-decision relocation planning'
        ],
        'faqs' => [
            ['q' => 'What is the difference between Subclass 189, 190, and 491?', 'a' => 'Subclass 189 is an independent permanent visa, Subclass 190 is a state-nominated permanent visa, and Subclass 491 is a 5-year regional provisional visa with a pathway to permanent residency.']
        ],
        'meta_title' => 'Australia Immigration & Skilled Migration | Global Era',
        'meta_description' => 'Guidance for Australian skilled migration visas (189, 190, 491) with Global Era.',
        'meta_keywords' => 'Australia immigration, SkillSelect, Subclass 189, Subclass 190, Global Era'
    ],
    [
        'id' => 3,
        'slug' => 'germany-immigration',
        'title' => 'Germany Immigration',
        'short_description' => 'Support for Germany’s Opportunity Card (Chancenkarte), EU Blue Card, and skilled worker residence pathways.',
        'description' => 'Germany offers streamlined immigration pathways for skilled graduates and experienced professionals under the Skilled Immigration Act, including the Opportunity Card (Chancenkarte) and EU Blue Card. Global Era helps you verify degree recognition (Anabin/ZAB) and prepare embassy-ready documentation.',
        'image' => ge_image('assets/images/immigration/germany-immigration.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/germany-banner.webp', 'https://images.unsplash.com/photo-1599946347371-68eb71b16afc?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-building-check',
        'official_source' => 'Make it in Germany & Federal Foreign Office — make-it-in-germany.com',
        'fees_processing' => 'National visa fees and embassy appointment wait times vary by German mission; consult the official German Missions portal.',
        'benefits' => [
            'EU Blue Card pathway with accelerated permanent settlement options',
            'Opportunity Card allows qualified candidates to seek employment in Germany',
            'Strong engineering, IT, healthcare, and research job market',
            'Family reunification options for spouses and dependent children'
        ],
        'eligibility' => [
            'Recognized university degree or vocational qualification (ZAB/Anabin check)',
            'Employment contract meeting salary thresholds (for EU Blue Card) or points criteria (for Opportunity Card)',
            'Proof of German or English proficiency depending on the chosen pathway',
            'Blocked account or financial means where required for job-seeker entry'
        ],
        'documents' => [
            'Passport, biometric photos, and completed national visa application',
            'Degree certificates and Anabin printouts or ZAB Statement of Comparability',
            'Signed employment contract or job-seeker financial proof',
            'Health insurance coverage and CV with motivation letter'
        ],
        'process' => [
            'Qualification recognition review (Anabin / ZAB)',
            'Pathway selection: Opportunity Card vs. EU Blue Card vs. Skilled Worker',
            'Document checklist compilation and certified translations if needed',
            'Embassy/VFS appointment preparation and submission',
            'Pre-departure briefing for registration (Anmeldung) in Germany'
        ],
        'faqs' => [
            ['q' => 'Do I need to know German for the EU Blue Card?', 'a' => 'German language skills are not strictly mandatory for an EU Blue Card if your employer confirms English is the working language, though German proficiency accelerates settlement.']
        ],
        'meta_title' => 'Germany Immigration & Opportunity Card | Global Era',
        'meta_description' => 'Explore Germany Opportunity Card and EU Blue Card pathways with Global Era.',
        'meta_keywords' => 'Germany immigration, Opportunity Card, EU Blue Card, Global Era'
    ],
    [
        'id' => 4,
        'slug' => 'permanent-residency',
        'title' => 'Permanent Residency',
        'short_description' => 'Comprehensive support for points-based and employer-sponsored permanent residency applications.',
        'description' => 'Securing permanent residency (PR) is a major milestone that requires meticulous documentation, accurate claims, and strict adherence to immigration authority guidelines. Global Era supports skilled applicants across Canada, Australia, and European settlement tracks.',
        'image' => ge_image('assets/images/immigration/pr-visa.webp', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/pr-banner.webp', 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-patch-check',
        'official_source' => 'Official destination immigration ministries (IRCC / Home Affairs)',
        'fees_processing' => 'Government fees and processing standards are determined solely by the destination country’s immigration authority.',
        'benefits' => [
            'Long-term residency stability without frequent visa renewals',
            'Broad employment mobility across authorized regions',
            'Access to social benefits and domestic tuition rates where applicable',
            'Pathway toward naturalization/citizenship upon meeting residency days'
        ],
        'eligibility' => [
            'Verified age, education, and skilled work experience criteria',
            'Valid language test scores meeting program benchmarks',
            'Clean background, police clearances, and medical admissibility',
            'Meeting minimum points or nomination thresholds'
        ],
        'documents' => [
            'Identity, civil status, and travel history documents',
            'Degree evaluations and skills assessments',
            'Detailed employment reference letters and financial proof',
            'Police clearance certificates and medicals'
        ],
        'process' => [
            'Comprehensive eligibility evaluation',
            'Credential and language readiness',
            'Profile submission and ranking optimization',
            'Final PR application filing upon invitation',
            'Decision and settlement orientation'
        ],
        'faqs' => [
            ['q' => 'Can Global Era guarantee PR approval?', 'a' => 'No consultancy can guarantee visa or PR approval. Final decisions rest solely with the respective government immigration authorities.']
        ],
        'meta_title' => 'Permanent Residency (PR) Guidance | Global Era',
        'meta_description' => 'Transparent guidance for Permanent Residency applications across leading destinations.',
        'meta_keywords' => 'Permanent Residency, PR Visa, Skilled Migration, Global Era'
    ],
    [
        'id' => 5,
        'slug' => 'express-entry',
        'title' => 'Express Entry',
        'short_description' => 'End-to-end support for Canada’s Federal Skilled Worker, CEC, and Federal Skilled Trades streams.',
        'description' => 'Express Entry is Canada’s online system for managing applications for permanent residence from skilled workers. Global Era helps you verify your NOC codes, calculate your Comprehensive Ranking System (CRS) score accurately, and prepare complete post-ITA documentation.',
        'image' => ge_image('assets/images/immigration/express-entry.webp', 'https://images.unsplash.com/photo-1519832979-6fa011b87667?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/canada-banner.webp', 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-lightning-charge',
        'official_source' => 'IRCC Express Entry Portal — canada.ca',
        'fees_processing' => 'IRCC application and right-of-permanent-residence fees apply upon ITA submission.',
        'benefits' => [
            'Streamlined electronic processing managed by IRCC',
            'Category-based selection draws for healthcare, STEM, trades, and French proficiency',
            'Potential boost from Provincial Nominee Program (+600 CRS points)',
            'Include spouse/partner and dependent children in one application'
        ],
        'eligibility' => [
            'Meet minimum criteria for FSWP, CEC, or FSTP',
            'Valid IELTS/CELPIP/TEF/TCF language scores',
            'Educational Credential Assessment (ECA) for foreign education',
            'Minimum 1 year of continuous skilled work experience (FSWP/CEC)'
        ],
        'documents' => [
            'Passport and birth certificates',
            'ECA report and language test results',
            'NOC-aligned employment reference letters',
            'Proof of settlement funds, PCC, and medical exam'
        ],
        'process' => [
            'Eligibility & CRS score evaluation',
            'ECA and language exam completion',
            'Express Entry profile creation in IRCC portal',
            'ITA receipt and e-APR document upload',
            'COPR issuance and travel readiness'
        ],
        'faqs' => [
            ['q' => 'How long is an Express Entry profile valid?', 'a' => 'An active Express Entry profile remains in the pool for 12 months unless you receive an Invitation to Apply earlier.']
        ],
        'meta_title' => 'Canada Express Entry Guidance | Global Era',
        'meta_description' => 'Prepare your Canada Express Entry profile and CRS documentation with Global Era.',
        'meta_keywords' => 'Express Entry, CRS score, Canada PR, IRCC, Global Era'
    ],
    [
        'id' => 6,
        'slug' => 'provincial-nominee-programs',
        'title' => 'Provincial Nominee Programs',
        'short_description' => 'Tailored guidance for Canadian provincial streams including OINP, BC PNP, AINP, SINP, and MPNP.',
        'description' => 'Each Canadian province and territory (except Quebec and Nunavut) operates its own Provincial Nominee Program (PNP) tailored to regional labour market needs. A provincial nomination adds 600 points to an Express Entry profile or provides a direct non-Express Entry PR pathway.',
        'image' => ge_image('assets/images/immigration/pnp.webp', 'https://images.unsplash.com/photo-1508739773434-c26b3d09e071?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/pnp-banner.webp', 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-diagram-3',
        'official_source' => 'Provincial Government Immigration Portals & IRCC',
        'fees_processing' => 'Provincial processing fees vary by province (e.g., Ontario, BC, Saskatchewan) in addition to federal IRCC fees.',
        'benefits' => [
            '+600 CRS points for Express Entry-aligned PNP nominations',
            'Targeted draws for in-demand occupations and regional graduates',
            'Options for candidates with lower federal CRS scores',
            'Clear regional settlement support'
        ],
        'eligibility' => [
            'Occupation alignment with provincial in-demand lists or job offer',
            'Demonstrated intention to reside in the nominating province',
            'Language, education, and work experience meeting specific stream rules'
        ],
        'documents' => [
            'Express Entry profile number (for enhanced streams)',
            'Employment verification and settlement plan',
            'Language scores, ECA, and provincial forms'
        ],
        'process' => [
            'Province-by-province eligibility screening',
            'Expression of Interest (EOI) or Notification of Interest tracking',
            'Provincial nomination application submission',
            'Federal PR application after nomination approval'
        ],
        'faqs' => [
            ['q' => 'Can I apply to multiple PNPs at once?', 'a' => 'You can submit Expressions of Interest to provinces where you genuinely intend to settle, provided you meet each stream’s rules.']
        ],
        'meta_title' => 'Provincial Nominee Programs (PNP) | Global Era',
        'meta_description' => 'Explore Canadian Provincial Nominee Programs (OINP, BC PNP, SINP) with Global Era.',
        'meta_keywords' => 'PNP, Provincial Nominee Program, OINP, BC PNP, Canada PR'
    ]
];

// -----------------------------------------------------------------------------
// 2. STUDY ABROAD PROGRAMS
// -----------------------------------------------------------------------------
$geData['study_abroad'] = [
    [
        'id' => 1,
        'slug' => 'study-in-canada',
        'title' => 'Study in Canada',
        'short_description' => 'Globally recognized degrees, co-op programs, and Post-Graduation Work Permit (PGWP) opportunities.',
        'description' => 'Canada is renowned for high academic standards, safe multicultural campuses, and practical co-op education. Global Era guides students through Designated Learning Institution (DLI) selection, Provincial Attestation Letter (PAL) requirements where applicable, and study permit documentation.',
        'image' => ge_image('assets/images/study/study-canada.webp', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/study-canada-banner.webp', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-mortarboard',
        'official_source' => 'IRCC Study Permit Guidelines — canada.ca',
        'fees_processing' => 'Study permit fee and biometrics fee are set by IRCC; tuition varies by institution and program.',
        'benefits' => [
            'World-class public universities and polytechnic colleges',
            'Co-op and internship integrated degree programs',
            'Part-time on-campus/off-campus work eligibility per current IRCC rules',
            'Post-Graduation Work Permit (PGWP) eligibility for qualifying programs'
        ],
        'eligibility' => [
            'Letter of Acceptance from a Designated Learning Institution (DLI)',
            'Provincial Attestation Letter (PAL) where required by IRCC',
            'Proof of tuition payment and required living-expense funds',
            'Academic transcripts and English/French proficiency scores'
        ],
        'documents' => [
            'Valid passport and Letter of Acceptance (LOA)',
            'Statement of Purpose (SOP) and academic transcripts',
            'IELTS / PTE / TOEFL scorecard',
            'Financial proof (GIC / bank statements / education loan)',
            'Medical examination confirmation'
        ],
        'process' => [
            'Career counselling and DLI/program shortlisting',
            'Offer letter application and tuition deposit',
            'Financial & SOP preparation',
            'Study permit filing and biometrics',
            'Pre-departure briefing and accommodation tips'
        ],
        'faqs' => [
            ['q' => 'What is a DLI in Canada?', 'a' => 'A Designated Learning Institution (DLI) is a school approved by a provincial or territorial government to host international students.']
        ],
        'meta_title' => 'Study in Canada | Global Era',
        'meta_description' => 'Comprehensive guidance to study in Canada, university admissions, and study permits with Global Era.',
        'meta_keywords' => 'Study in Canada, Canada Student Visa, DLI, PGWP, Global Era'
    ],
    [
        'id' => 2,
        'slug' => 'study-in-australia',
        'title' => 'Study in Australia',
        'short_description' => 'Research-driven universities, Group of Eight institutions, and post-study work rights.',
        'description' => 'Australia hosts globally ranked universities known for research excellence, industry-connected curricula, and vibrant student cities. Global Era supports you with course selection, Genuine Student (GS) statement preparation, and Subclass 500 Student Visa filing.',
        'image' => ge_image('assets/images/study/study-australia.webp', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/study-australia-banner.webp', 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-book',
        'official_source' => 'Department of Home Affairs (Subclass 500) — immi.homeaffairs.gov.au',
        'fees_processing' => 'Subclass 500 visa application charge and processing times are published by Home Affairs.',
        'benefits' => [
            'Globally recognized qualifications under the Australian Qualifications Framework',
            'Post-study work opportunities under Temporary Graduate Visa (Subclass 485)',
            'Overseas Student Health Cover (OSHC) protection',
            'Merit scholarships offered by Australian universities'
        ],
        'eligibility' => [
            'Confirmation of Enrolment (CoE) from a CRICOS-registered provider',
            'Meeting the Genuine Student (GS) requirement',
            'English proficiency (IELTS, PTE, TOEFL)',
            'Financial capacity evidence and OSHC'
        ],
        'documents' => [
            'Passport and Confirmation of Enrolment (CoE)',
            'Genuine Student (GS) responses and academic records',
            'OSHC policy certificate and financial evidence',
            'English test scorecard'
        ],
        'process' => [
            'Course and university shortlisting',
            'Application submission and conditional/unconditional offer',
            'Tuition deposit, OSHC, and CoE issuance',
            'Subclass 500 visa lodgement',
            'Pre-departure orientation'
        ],
        'faqs' => [
            ['q' => 'What is the Genuine Student (GS) requirement?', 'a' => 'It assesses whether an applicant genuinely intends to stay in Australia primarily to study, considering academic background, course relevance, and circumstances.']
        ],
        'meta_title' => 'Study in Australia | Global Era',
        'meta_description' => 'Explore top Australian universities, CoE process, and Subclass 500 visa support with Global Era.',
        'meta_keywords' => 'Study in Australia, Subclass 500, Australian Universities, Global Era'
    ],
    [
        'id' => 3,
        'slug' => 'study-in-usa',
        'title' => 'Study in USA',
        'short_description' => 'Access leading US universities, STEM OPT extensions, and flexible interdisciplinary curricula.',
        'description' => 'The United States remains a premier destination for undergraduate, master’s, and doctoral studies, offering unmatched research funding, flexible majors, and Optional Practical Training (OPT). Global Era assists with university shortlisting, SOP/LOR guidance, I-20 documentation, and F-1 visa interview preparation.',
        'image' => ge_image('assets/images/study/study-usa.webp', 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/study-usa-banner.webp', 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-award',
        'official_source' => 'U.S. Department of State & Study in the States — travel.state.gov',
        'fees_processing' => 'SEVIS I-901 fee and MRV visa application fee apply as set by DHS and U.S. Department of State.',
        'benefits' => [
            'Flexible curriculum with major/minor combinations',
            'Up to 12 months OPT (and 24-month STEM OPT extension for eligible degrees)',
            'Extensive assistantships, fellowships, and campus research opportunities',
            'Globally respected degree credentials'
        ],
        'eligibility' => [
            'Form I-20 issued by a SEVP-certified US institution',
            'Academic transcripts and standardized tests (SAT/GRE/GMAT where required)',
            'English proficiency (TOEFL, IELTS, or Duolingo)',
            'Liquid financial documentation covering first-year expenses'
        ],
        'documents' => [
            'Passport, Form I-20, and DS-160 confirmation',
            'SEVIS I-901 payment receipt',
            'Academic transcripts, test scores, and financial affidavits',
            'SOP, resume, and recommendation letters'
        ],
        'process' => [
            'University shortlisting (ambitious, target, safe)',
            'Application, SOP, and scholarship submissions',
            'I-20 issuance and SEVIS fee payment',
            'DS-160 filing and F-1 visa mock interview coaching',
            'Pre-departure checklist'
        ],
        'faqs' => [
            ['q' => 'What is STEM OPT?', 'a' => 'Eligible F-1 students graduating with designated STEM degrees may apply for a 24-month extension of post-completion Optional Practical Training.']
        ],
        'meta_title' => 'Study in USA | Global Era',
        'meta_description' => 'Apply to US universities and prepare for your F-1 student visa interview with Global Era.',
        'meta_keywords' => 'Study in USA, F-1 Visa, US Universities, STEM OPT, Global Era'
    ],
    [
        'id' => 4,
        'slug' => 'study-in-uk',
        'title' => 'Study in UK',
        'short_description' => 'Fast-track 1-year master’s degrees, Russell Group institutions, and the Graduate Route.',
        'description' => 'The United Kingdom combines centuries of academic heritage with focused 3-year undergraduate and 1-year master’s programs. Global Era supports students with UCAS and direct university applications, CAS preparation, and UK Student Route visa compliance.',
        'image' => ge_image('assets/images/study/study-uk.webp', 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/study-uk-banner.webp', 'https://images.unsplash.com/photo-1526129318478-62ed807ebdf9?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-bank',
        'official_source' => 'UK Visas and Immigration (UKVI) — gov.uk/student-visa',
        'fees_processing' => 'UK Student Visa fee and Immigration Health Surcharge (IHS) are published on GOV.UK.',
        'benefits' => [
            '1-year intensive master’s programs reduce total time and living costs',
            'Post-study work opportunities via the UK Graduate Route',
            'Rich academic culture across England, Scotland, Wales, and Northern Ireland',
            'Transparent CAS-based admission process'
        ],
        'eligibility' => [
            'Confirmation of Acceptance for Studies (CAS) from a licensed UK sponsor',
            'English proficiency (IELTS UKVI or accepted university equivalent)',
            'Financial maintenance funds held for the required consecutive period',
            'TB test certificate where required by nationality'
        ],
        'documents' => [
            'Passport and CAS statement',
            'Academic transcripts and English test certificate',
            'Bank statements or education loan sanction letter',
            'IHS payment confirmation and TB certificate (if applicable)'
        ],
        'process' => [
            'Course selection and UCAS/direct university applications',
            'Offer acceptance and deposit payment',
            'Credibility interview prep and CAS issuance',
            'UKVI Student Visa filing and biometrics',
            'Pre-departure and BRP/eVisa guidance'
        ],
        'faqs' => [
            ['q' => 'Can I study a 1-year Master’s in the UK?', 'a' => 'Yes, most taught postgraduate (Master’s) programs in the UK are 12 months full-time.']
        ],
        'meta_title' => 'Study in UK | Global Era',
        'meta_description' => 'Explore UK universities, CAS requirements, and UK Student Visa support with Global Era.',
        'meta_keywords' => 'Study in UK, UK Student Visa, CAS, Graduate Route, Global Era'
    ],
    [
        'id' => 5,
        'slug' => 'study-in-germany',
        'title' => 'Study in Germany',
        'short_description' => 'Public universities with low/no tuition fees, English-taught STEM tracks, and strong industry links.',
        'description' => 'Germany is a top European choice for engineering, computer science, business, and applied sciences, with many public universities charging zero or minimal semester fees. Global Era helps with Uni-Assist applications, APS certification where required, blocked account setup, and German student visa filing.',
        'image' => ge_image('assets/images/study/study-germany.webp', 'https://images.unsplash.com/photo-1527866959252-deab85ef7d1b?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/germany-banner.webp', 'https://images.unsplash.com/photo-1599946347371-68eb71b16afc?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-gear',
        'official_source' => 'DAAD & German Federal Foreign Office — daad.de',
        'fees_processing' => 'National student visa fee and blocked account threshold are set by German authorities.',
        'benefits' => [
            'High-quality public universities with minimal semester contributions',
            'Growing catalog of English-taught Bachelor’s and Master’s programs',
            '18-month post-study job-seeker residence permit after graduation',
            'Strong R&D and manufacturing career ecosystem'
        ],
        'eligibility' => [
            'University admission letter (Zulassungsbescheid)',
            'APS certificate (for applicants from applicable countries such as India)',
            'Proof of financial resources (typically via a German Blocked Account)',
            'Language proficiency (IELTS/TOEFL or TestDaF/Goethe)'
        ],
        'documents' => [
            'Passport and university admission letter',
            'Blocked account confirmation and health insurance',
            'APS certificate (where applicable) and academic transcripts',
            'SOP, CV, and language certificates'
        ],
        'process' => [
            'Shortlisting public/private universities and Uni-Assist prep',
            'APS certification & university applications',
            'Admission offer and blocked account opening',
            'German Student Visa submission',
            'Arrival & city registration guidance'
        ],
        'faqs' => [
            ['q' => 'Are all courses in Germany taught in German?', 'a' => 'No, hundreds of Master’s and several Bachelor’s programs—especially in STEM and Management—are taught entirely in English.']
        ],
        'meta_title' => 'Study in Germany | Global Era',
        'meta_description' => 'Guidance for German public universities, APS, blocked accounts, and student visas with Global Era.',
        'meta_keywords' => 'Study in Germany, German Public Universities, Blocked Account, Global Era'
    ],
    [
        'id' => 6,
        'slug' => 'study-in-new-zealand',
        'title' => 'Study in New Zealand',
        'short_description' => 'Innovative universities, safe communities, and post-study work visa pathways.',
        'description' => 'New Zealand offers a practical, student-centered learning environment across all eight state-funded universities and accredited institutes of technology. Global Era assists with offer applications, Funds Transfer Scheme (FTS) guidance, and Fee Paying Student Visa filing.',
        'image' => ge_image('assets/images/study/study-nz.webp', 'https://images.unsplash.com/photo-1507699622108-4be3abd695ad?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/nz-banner.webp', 'https://images.unsplash.com/photo-1469521669194-babb45599def?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-tree',
        'official_source' => 'Immigration New Zealand — immigration.govt.nz',
        'fees_processing' => 'Student visa fees and processing timelines are published by Immigration New Zealand.',
        'benefits' => [
            'Globally ranked state universities focused on research and applied skills',
            'Post-study work visa options for eligible degree graduates',
            'Safe, welcoming environment with strong student support services',
            'Part-time work rights during study semesters'
        ],
        'eligibility' => [
            'Offer of Place from an NZQA-approved education provider',
            'Proof of sufficient funds for tuition and living expenses',
            'English proficiency (IELTS, PTE, TOEFL)',
            'Health and character requirements'
        ],
        'documents' => [
            'Passport and Offer of Place',
            'Academic transcripts and English test results',
            'Financial documents / FTS evidence',
            'Medical and police clearance certificates'
        ],
        'process' => [
            'Program and institution selection',
            'Offer of Place application',
            'Financial documentation & visa lodgement',
            'Approval in Principle (AIP) and tuition payment',
            'E-visa issuance and travel preparation'
        ],
        'faqs' => [
            ['q' => 'What is Approval in Principle (AIP)?', 'a' => 'Immigration New Zealand often issues an AIP after assessing your visa application, instructing you to pay tuition fees before issuing the final e-visa.']
        ],
        'meta_title' => 'Study in New Zealand | Global Era',
        'meta_description' => 'Discover New Zealand universities and student visa guidance with Global Era.',
        'meta_keywords' => 'Study in New Zealand, NZ Student Visa, Global Era'
    ],
    [
        'id' => 7,
        'slug' => 'study-in-europe',
        'title' => 'Study in Europe',
        'short_description' => 'Diverse English-taught programs across France, Ireland, Netherlands, and Schengen destinations.',
        'description' => 'Europe offers an extraordinary blend of affordable tuition, historic institutions, and dynamic international job hubs in France, Ireland, the Netherlands, and beyond. Global Era helps students compare countries, manage Campus France or national portals, and prepare compliant visa files.',
        'image' => ge_image('assets/images/study/study-europe.webp', 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/europe-banner.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-globe-europe-africa',
        'official_source' => 'Study in Europe / National Consulates (e.g., Campus France, Irish Immigration)',
        'fees_processing' => 'Long-stay student visa fees and requirements vary by EU member state.',
        'benefits' => [
            'Wide selection of English-taught Business, Tech, and Design programs',
            'Schengen mobility for cultural and academic exploration',
            'Post-study job-search extensions in countries like Ireland and France',
            'Competitive tuition fees and merit scholarships'
        ],
        'eligibility' => [
            'Admission offer from an accredited European institution',
            'Proof of accommodation and sufficient living funds',
            'Comprehensive health/travel insurance',
            'Language proficiency as specified by the program'
        ],
        'documents' => [
            'Valid passport and admission letter',
            'Campus France / national pre-consular confirmation where required',
            'Financial proof and accommodation booking',
            'Academic transcripts and insurance'
        ],
        'process' => [
            'Country and program comparison',
            'University application and scholarship review',
            'National pre-visa registration (e.g., Campus France)',
            'Embassy/VFS long-stay student visa filing',
            'Pre-departure orientation'
        ],
        'faqs' => [
            ['q' => 'Which European countries offer strong English-taught IT & Business programs?', 'a' => 'Ireland, France, Germany, the Netherlands, and Sweden offer extensive English-taught portfolios at both Bachelor’s and Master’s levels.']
        ],
        'meta_title' => 'Study in Europe | Global Era',
        'meta_description' => 'Explore top European study destinations including France, Ireland, and Germany with Global Era.',
        'meta_keywords' => 'Study in Europe, Study in France, Study in Ireland, Global Era'
    ]
];

// -----------------------------------------------------------------------------
// 3. WORK ABROAD PROGRAMS
// -----------------------------------------------------------------------------
$geData['work_abroad'] = [
    [
        'id' => 1,
        'slug' => 'work-in-canada',
        'title' => 'Work in Canada',
        'short_description' => 'Guidance on LMIA-based work permits, International Mobility Program, and post-study work pathways.',
        'description' => 'Canada’s labour market offers opportunities across technology, healthcare, engineering, hospitality, and skilled trades. Global Era explains legal work authorization pathways—including employer-specific LMIA permits and open work permits—helping candidates prepare compliant documentation.',
        'image' => ge_image('assets/images/services/work-canada.webp', 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/work-banner.webp', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-briefcase',
        'official_source' => 'IRCC Work Permits — canada.ca',
        'fees_processing' => 'Work permit and biometric fees are set by IRCC. Note: Global Era provides visa documentation guidance and does not sell job offers.',
        'benefits' => [
            'Gain Canadian work experience eligible for CEC Permanent Residency',
            'Spousal open work permit eligibility in qualifying categories',
            'Transparent employer and employee compliance standards'
        ],
        'eligibility' => [
            'Valid job offer supported by a positive LMIA (unless LMIA-exempt)',
            'Qualifications and work experience matching the offered NOC role',
            'Language ability and admissibility requirements'
        ],
        'documents' => [
            'Passport, job offer letter, and LMIA copy / exemption number',
            'Resume, educational credentials, and employment reference letters',
            'Police clearances and medical examination if required'
        ],
        'process' => [
            'Work permit category verification',
            'Document audit and employer-provided paper review',
            'Online IRCC work permit application',
            'Biometrics and decision'
        ],
        'faqs' => [
            ['q' => 'Does Global Era guarantee overseas job placement?', 'a' => 'No. We provide transparent documentation, credential readiness, and work-visa filing guidance for eligible candidates.']
        ],
        'meta_title' => 'Work in Canada | Global Era',
        'meta_description' => 'Understand Canadian work permit categories, LMIA requirements, and visa documentation with Global Era.',
        'meta_keywords' => 'Work in Canada, Canada Work Permit, LMIA, Global Era'
    ],
    [
        'id' => 2,
        'slug' => 'work-in-australia',
        'title' => 'Work in Australia',
        'short_description' => 'Information and documentation support for employer-sponsored and skilled temporary work visas.',
        'description' => 'Australia’s employer-sponsored and skilled work visas enable qualified professionals to work with approved Australian sponsors. Global Era assists with skills verification, English readiness, and visa documentation compliance.',
        'image' => ge_image('assets/images/services/work-australia.webp', 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/australia-banner.webp', 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-building',
        'official_source' => 'Australian Department of Home Affairs',
        'fees_processing' => 'Set by the Australian Department of Home Affairs based on visa subclass.',
        'benefits' => [
            'Pathways to permanent residence after qualifying sponsorship periods',
            'Family member inclusion for eligible primary applicants',
            'Competitive remuneration and workplace protections'
        ],
        'eligibility' => [
            'Nomination by an approved Australian employer (where applicable)',
            'Relevant work experience and occupation alignment',
            'English proficiency and character/health clearance'
        ],
        'documents' => [
            'Passport and nomination approval reference',
            'Skills assessment (if required) and employment evidence',
            'English test results and police clearances'
        ],
        'process' => [
            'Eligibility & occupation check',
            'Credential and employment verification',
            'Visa application preparation and lodgement',
            'Health/character checks and decision'
        ],
        'faqs' => [
            ['q' => 'Can I bring my family on an Australian work visa?', 'a' => 'Many skilled work subclasses allow eligible spouses and dependent children to be included as secondary applicants.']
        ],
        'meta_title' => 'Work in Australia | Global Era',
        'meta_description' => 'Guidance on Australian work visa requirements and documentation with Global Era.',
        'meta_keywords' => 'Work in Australia, Australian Work Visa, Global Era'
    ],
    [
        'id' => 3,
        'slug' => 'work-in-germany',
        'title' => 'Work in Germany',
        'short_description' => 'EU Blue Card, Skilled Worker Visa, and Opportunity Card documentation guidance.',
        'description' => 'Germany actively welcomes international specialists in IT, engineering, healthcare, and skilled trades. Global Era guides professionals through degree recognition, Opportunity Card applications, and national work visa submissions.',
        'image' => ge_image('assets/images/services/work-germany.webp', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/germany-banner.webp', 'https://images.unsplash.com/photo-1599946347371-68eb71b16afc?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-cpu',
        'official_source' => 'Make it in Germany — make-it-in-germany.com',
        'fees_processing' => 'National visa fees apply at German consulates/VFS centers.',
        'benefits' => [
            'Clear statutory pathways for university graduates and vocational workers',
            'Opportunity Card allows on-ground job searching in Germany',
            'Long-term settlement options after qualifying contributions'
        ],
        'eligibility' => [
            'Recognized degree/vocational qualification',
            'Job offer or Opportunity Card points eligibility',
            'Health insurance and financial sufficiency'
        ],
        'documents' => [
            'Passport, degree certificates, and Anabin/ZAB recognition',
            'Employment contract or Opportunity Card financial proof',
            'CV, cover letter, and language certificates'
        ],
        'process' => [
            'Qualification recognition check',
            'Visa category selection',
            'Document verification and appointment booking',
            'Consular submission and arrival preparation'
        ],
        'faqs' => [
            ['q' => 'What is the Opportunity Card (Chancenkarte)?', 'a' => 'A points-based residence permit allowing eligible non-EU skilled workers to enter Germany for up to one year to search for qualified employment.']
        ],
        'meta_title' => 'Work in Germany | Global Era',
        'meta_description' => 'Explore German work visas, EU Blue Card, and Opportunity Card with Global Era.',
        'meta_keywords' => 'Work in Germany, EU Blue Card, Chancenkarte, Global Era'
    ],
    [
        'id' => 4,
        'slug' => 'work-in-uk',
        'title' => 'Work in UK',
        'short_description' => 'Skilled Worker route and Certificate of Sponsorship (CoS) visa guidance.',
        'description' => 'The UK Skilled Worker route enables eligible professionals with a job offer from a Home Office-licensed sponsor to work in the United Kingdom. Global Era assists applicants in verifying CoS details, English requirements, and UKVI visa submissions.',
        'image' => ge_image('assets/images/services/work-uk.webp', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/study-uk-banner.webp', 'https://images.unsplash.com/photo-1526129318478-62ed807ebdf9?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-briefcase-fill',
        'official_source' => 'GOV.UK Skilled Worker Visa — gov.uk/skilled-worker-visa',
        'fees_processing' => 'UKVI application fee and Immigration Health Surcharge apply.',
        'benefits' => [
            'Work in eligible skilled roles with licensed UK employers',
            'Pathway to Indefinite Leave to Remain (ILR) after 5 years of qualifying stay',
            'Ability to bring eligible partner and children'
        ],
        'eligibility' => [
            'Valid Certificate of Sponsorship (CoS) from a licensed UK sponsor',
            'Job at an eligible skill level meeting current salary thresholds',
            'English language requirement and maintenance funds'
        ],
        'documents' => [
            'Passport and CoS reference number',
            'English proficiency evidence and TB certificate (if applicable)',
            'Criminal record certificate (for specified occupations) and bank statements'
        ],
        'process' => [
            'CoS & eligibility review',
            'Online UKVI application and IHS payment',
            'Biometrics appointment',
            'Decision and travel readiness'
        ],
        'faqs' => [
            ['q' => 'Can I switch employers on a UK Skilled Worker visa?', 'a' => 'Yes, you can apply to update your visa with a new Certificate of Sponsorship from another licensed sponsor before changing roles.']
        ],
        'meta_title' => 'Work in UK | Global Era',
        'meta_description' => 'Guidance for UK Skilled Worker visa applications and CoS documentation with Global Era.',
        'meta_keywords' => 'Work in UK, UK Skilled Worker Visa, CoS, Global Era'
    ],
    [
        'id' => 5,
        'slug' => 'work-in-europe',
        'title' => 'Work in Europe',
        'short_description' => 'Support for national work permits and EU Blue Card routes across key European economies.',
        'description' => 'From Ireland’s Critical Skills Employment Permit to the Netherlands’ Highly Skilled Migrant scheme and France’s Talent Passport, Europe offers targeted pathways for international professionals. Global Era helps you understand national documentation standards.',
        'image' => ge_image('assets/images/services/work-europe.webp', 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/europe-banner.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-globe2',
        'official_source' => 'EU Immigration Portal — immigration-portal.ec.europa.eu',
        'fees_processing' => 'Work permit and long-stay visa fees depend on the specific EU member state.',
        'benefits' => [
            'Access to thriving European tech, life sciences, and engineering hubs',
            'Strong work-life balance and statutory employee protections',
            'Schengen travel flexibility for residence permit holders'
        ],
        'eligibility' => [
            'Binding employment contract or work permit approval from national authorities',
            'Verified academic or professional qualifications',
            'Clean background and health insurance'
        ],
        'documents' => [
            'Passport and work authorization approval',
            'Apostilled/legalized academic and civil documents where required',
            'Employment contract and accommodation proof'
        ],
        'process' => [
            'Destination work-route assessment',
            'Document legalization/apostille guidance',
            'National D-visa filing',
            'Relocation checklist'
        ],
        'faqs' => [
            ['q' => 'Do documents need to be apostilled for Europe?', 'a' => 'Many European embassies require degree and birth/marriage certificates to be apostilled or legalized prior to visa filing.']
        ],
        'meta_title' => 'Work in Europe | Global Era',
        'meta_description' => 'Explore European work visa and permit documentation support with Global Era.',
        'meta_keywords' => 'Work in Europe, EU Blue Card, European Work Permit, Global Era'
    ],
    [
        'id' => 6,
        'slug' => 'work-in-uae',
        'title' => 'Work in UAE',
        'short_description' => 'Guidance on UAE employment residence visas, Golden Visa categories, and document attestation.',
        'description' => 'The United Arab Emirates is a global commercial hub offering residence visas for skilled professionals, investors, and specialists. Global Era assists with degree attestation workflows, Green/Golden Visa eligibility checks, and entry-permit documentation.',
        'image' => ge_image('assets/images/services/work-uae.webp', 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/uae-banner.webp', 'https://images.unsplash.com/photo-1518684079-3c830dcef090?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-buildings',
        'official_source' => 'ICP & GDRFA Dubai — u.ae',
        'fees_processing' => 'Set by ICP / GDRFA and typically coordinated by the sponsoring entity or applicant for self-sponsored categories.',
        'benefits' => [
            'Tax-free personal income environment under current UAE regulations',
            'Self-sponsored Green Visa and 10-year Golden Visa options for eligible profiles',
            'Strategic global connectivity and modern infrastructure'
        ],
        'eligibility' => [
            'Qualifying employment offer or Golden/Green Visa eligibility criteria',
            'Attested educational certificates (MOFAIC / home-country attestation)',
            'Medical fitness test and Emirates ID registration upon arrival'
        ],
        'documents' => [
            'Valid passport and passport-size photographs',
            'MOFA-attested degree certificates',
            'Employment contract or financial/salary proof for self-sponsored visas'
        ],
        'process' => [
            'Category & attestation assessment',
            'Document attestation coordination',
            'Entry permit / visa documentation support',
            'Arrival medical & Emirates ID guidance'
        ],
        'faqs' => [
            ['q' => 'Why is degree attestation important for the UAE?', 'a' => 'UAE authorities require educational degrees to be attested by home-country ministries, the UAE Embassy, and MOFAIC for skilled-category residence visas.']
        ],
        'meta_title' => 'Work in UAE | Global Era',
        'meta_description' => 'UAE work visa, Golden Visa, and document attestation guidance with Global Era.',
        'meta_keywords' => 'Work in UAE, UAE Golden Visa, Dubai Work Visa, Global Era'
    ]
];

// -----------------------------------------------------------------------------
// 4. VISA SERVICES (Core 8 Visa Categories)
// -----------------------------------------------------------------------------
$geData['visa_services'] = [
    [
        'id' => 1,
        'slug' => 'student-visa',
        'title' => 'Student Visa',
        'short_description' => 'Complete university admission and student visa filing support for Canada, Australia, UK, USA, and Europe.',
        'description' => 'Applying for a student visa requires more than an offer letter—it demands a coherent Statement of Purpose, transparent financial documentation, and strict compliance with country-specific rules. Global Era supports students from course selection through visa submission.',
        'image' => ge_image('assets/images/services/student-visa.webp', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/student-visa-banner.webp', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-mortarboard-fill',
        'official_source' => 'Destination Country Immigration Authorities (IRCC / Home Affairs / UKVI / US State Dept)',
        'fees_processing' => 'Government visa fees and processing timelines vary by destination and intake volume.',
        'benefits' => [
            'Tailored university and course shortlisting aligned with career goals',
            'Structured SOP, GS, and financial file review',
            'Mock interview preparation for F-1 and UK credibility interviews',
            'Pre-departure and accommodation orientation'
        ],
        'eligibility' => [
            'Unconditional offer / LOA / CoE / I-20 / CAS from an accredited institution',
            'Approved English or local language proficiency score',
            'Verifiable financial support for tuition and living costs',
            'Clean academic and immigration history'
        ],
        'documents' => [
            'Valid passport and admission confirmation',
            'Academic transcripts, diplomas, and language scorecards',
            'Statement of Purpose (SOP) / Genuine Student statement',
            'Bank statements, GIC, or education loan sanction letters',
            'Medical and police clearances where required'
        ],
        'process' => [
            'Profile evaluation & destination selection',
            'University applications & offer acceptance',
            'Financial & SOP compliance check',
            'Visa application filing & biometrics',
            'Decision & pre-departure briefing'
        ],
        'faqs' => [
            ['q' => 'When should I start my student visa application?', 'a' => 'Ideally 6 to 9 months before your intended intake to allow time for admissions, financial preparation, and embassy processing.']
        ],
        'meta_title' => 'Student Visa Services | Global Era',
        'meta_description' => 'Expert student visa filing and overseas education counselling with Global Era.',
        'meta_keywords' => 'Student Visa, Study Abroad Visa, F-1 Visa, Study Permit, Global Era'
    ],
    [
        'id' => 2,
        'slug' => 'work-visa',
        'title' => 'Work Visa',
        'short_description' => 'Documentation and filing assistance for skilled worker, employer-sponsored, and job-seeker visas.',
        'description' => 'Navigating international work visas requires careful alignment between your qualifications, employment offer or sponsorship, and national immigration rules. Global Era provides clear checklists and application preparation for major global work destinations.',
        'image' => ge_image('assets/images/services/work-visa.webp', 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/work-banner.webp', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-briefcase-fill',
        'official_source' => 'Official Government Immigration Portals',
        'fees_processing' => 'Government filing and biometric fees depend on destination and permit duration.',
        'benefits' => [
            'Thorough verification of sponsorship or job-seeker documents',
            'Accurate occupation and qualification mapping',
            'Guidance on dependent family member applications'
        ],
        'eligibility' => [
            'Qualifying job offer/sponsorship or eligible job-seeker criteria',
            'Relevant academic degrees and verified work experience',
            'Language proficiency and clean background'
        ],
        'documents' => [
            'Valid passport and employment contract / sponsorship certificate',
            'Degree evaluations and employment reference letters',
            'Police clearance certificates and medicals'
        ],
        'process' => [
            'Work route assessment',
            'Credential and employer document review',
            'Visa application submission',
            'Biometrics and decision tracking'
        ],
        'faqs' => [
            ['q' => 'Can I convert a work visa to permanent residency?', 'a' => 'Many countries offer PR pathways after completing qualifying skilled work experience, subject to meeting current eligibility rules.']
        ],
        'meta_title' => 'Work Visa Services | Global Era',
        'meta_description' => 'Structured work visa documentation and filing guidance with Global Era.',
        'meta_keywords' => 'Work Visa, Skilled Worker Visa, Global Era'
    ],
    [
        'id' => 3,
        'slug' => 'pr-visa',
        'title' => 'PR Visa',
        'short_description' => 'Points-based and nomination-backed Permanent Residency guidance for Canada and Australia.',
        'description' => 'Our PR Visa service focuses on thorough eligibility assessments, credential evaluations, and meticulous documentation for skilled professionals seeking long-term settlement in Canada, Australia, and other leading destinations.',
        'image' => ge_image('assets/images/services/pr-visa.webp', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/pr-banner.webp', 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-patch-check-fill',
        'official_source' => 'IRCC / Australian Department of Home Affairs',
        'fees_processing' => 'Set by the respective immigration authority.',
        'benefits' => [
            'Comprehensive CRS / SkillSelect points evaluation',
            'ECA and skills assessment documentation guidance',
            'Complete post-invitation application review'
        ],
        'eligibility' => [
            'Age, education, skilled work experience, and language test benchmarks',
            'Meeting draw cut-offs or provincial/state nomination criteria'
        ],
        'documents' => [
            'Passports, civil status documents, ECA/Skills Assessment',
            'Language test results, work references, and settlement funds'
        ],
        'process' => [
            'Eligibility audit',
            'Assessments & language scores',
            'EOI / Express Entry profile',
            'PR filing upon invitation'
        ],
        'faqs' => [
            ['q' => 'How long does PR processing take?', 'a' => 'Processing times vary by program and authority; check IRCC or Home Affairs processing-time tools for current estimates.']
        ],
        'meta_title' => 'PR Visa Services | Global Era',
        'meta_description' => 'Permanent Residency (PR) visa guidance for skilled professionals with Global Era.',
        'meta_keywords' => 'PR Visa, Permanent Residency, Canada PR, Australia PR'
    ],
    [
        'id' => 4,
        'slug' => 'visitor-visa',
        'title' => 'Visitor Visa',
        'short_description' => 'Tourist, family visit, and short-stay visa assistance with strong home-ties documentation.',
        'description' => 'Whether you are travelling for tourism, visiting family abroad, or attending a graduation ceremony, a well-organized visitor visa application is essential. Global Era helps you present clear travel itineraries, financial proof, and home-country ties.',
        'image' => ge_image('assets/images/services/visitor-visa.webp', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/visitor-banner.webp', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-airplane',
        'official_source' => 'Destination Embassies & Consulates (TRV / B1-B2 / Subclass 600 / Schengen)',
        'fees_processing' => 'Consular visa and VFS/VAC service fees vary by country.',
        'benefits' => [
            'Clear travel purpose and itinerary presentation',
            'Thorough financial and employment/business ties checklist',
            'Invitation letter formatting for family visits'
        ],
        'eligibility' => [
            'Genuine temporary visitor intent',
            'Sufficient funds for travel and stay',
            'Demonstrated ties to home country (employment, business, family, property)'
        ],
        'documents' => [
            'Valid passport and travel history',
            'Bank statements, ITRs, and employment leave letter or business proof',
            'Invitation letter (if visiting family/friends) and itinerary'
        ],
        'process' => [
            'Travel purpose & profile review',
            'Document checklist & cover letter preparation',
            'Online filing and biometrics/interview booking',
            'Decision tracking'
        ],
        'faqs' => [
            ['q' => 'Can I work on a visitor visa?', 'a' => 'No. Visitor/tourist visas strictly prohibit employment in the destination country.']
        ],
        'meta_title' => 'Visitor & Tourist Visa Services | Global Era',
        'meta_description' => 'Apply for Canada, USA, UK, Australia, and Schengen visitor visas with Global Era.',
        'meta_keywords' => 'Visitor Visa, Tourist Visa, TRV, B2 Visa, Schengen Visa'
    ],
    [
        'id' => 5,
        'slug' => 'business-visa',
        'title' => 'Business Visa',
        'short_description' => 'Short-term business travel, conference, trade fair, and corporate meeting visa support.',
        'description' => 'Global Era assists founders, executives, and corporate teams with short-stay business visa applications for international conferences, client meetings, and trade exhibitions.',
        'image' => ge_image('assets/images/services/business-visa.webp', 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/business-banner.webp', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-building-fill-check',
        'official_source' => 'Official Consular Business Visa Portals',
        'fees_processing' => 'Consular fees depend on destination country and visa validity.',
        'benefits' => [
            'Accurate corporate invitation and sponsorship documentation',
            'Fast, organized filing for urgent business travel',
            'Clear compliance with permitted business-visitor activities'
        ],
        'eligibility' => [
            'Confirmed business purpose (meetings, conference, negotiations)',
            'Active employment or business ownership in home country',
            'Sufficient corporate or personal travel funding'
        ],
        'documents' => [
            'Passport, business invitation letter, and conference registration',
            'Company incorporation/GST/tax documents and bank statements',
            'Flight/hotel reservations and travel insurance'
        ],
        'process' => [
            'Business travel review',
            'Invitation & corporate document audit',
            'Application filing and appointment scheduling',
            'Visa collection'
        ],
        'faqs' => [
            ['q' => 'What activities are allowed on a business visitor visa?', 'a' => 'Typically meetings, conferences, contract negotiations, and site visits—not hands-on paid employment in the host country.']
        ],
        'meta_title' => 'Business Visa Services | Global Era',
        'meta_description' => 'Professional business visa documentation for international conferences and corporate travel.',
        'meta_keywords' => 'Business Visa, B1 Visa, Corporate Travel Visa, Global Era'
    ],
    [
        'id' => 6,
        'slug' => 'family-visa',
        'title' => 'Family Visa',
        'short_description' => 'Support for sponsoring parents, dependent children, and eligible family members abroad.',
        'description' => 'Reuniting with loved ones requires careful verification of relationship proof, sponsor income thresholds, and immigration forms. Global Era provides empathetic, detail-oriented support for family sponsorship and dependent visas.',
        'image' => ge_image('assets/images/services/family-visa.webp', 'https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/family-banner.webp', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-people-fill',
        'official_source' => 'IRCC / Home Affairs / UKVI Family Migration',
        'fees_processing' => 'Government sponsorship and applicant fees apply per authority guidelines.',
        'benefits' => [
            'Structured relationship and financial sponsorship checklists',
            'Minimized risk of delays due to missing civil documents',
            'Clear guidance from sponsorship approval to landing'
        ],
        'eligibility' => [
            'Eligible sponsor (citizen, PR, or qualifying visa holder)',
            'Verified family relationship and meeting income/undertaking rules',
            'Medical and character admissibility of applicants'
        ],
        'documents' => [
            'Passports, birth/marriage certificates, and sponsor status proof',
            'Sponsor tax notices, employment letters, and financial evidence',
            'Police clearances and medical examinations'
        ],
        'process' => [
            'Sponsor & relationship eligibility check',
            'Document compilation and translations',
            'Sponsorship & visa submission',
            'Biometrics, medicals, and final decision'
        ],
        'faqs' => [
            ['q' => 'Who can be sponsored under family visas?', 'a' => 'Rules vary by country, generally covering spouses/partners, dependent children, and in specific programs, parents and grandparents.']
        ],
        'meta_title' => 'Family Visa & Sponsorship | Global Era',
        'meta_description' => 'Guidance for family sponsorship and dependent visas with Global Era.',
        'meta_keywords' => 'Family Visa, Family Sponsorship, Dependent Visa, Global Era'
    ],
    [
        'id' => 7,
        'slug' => 'spouse-visa',
        'title' => 'Spouse Visa',
        'short_description' => 'Dedicated support for spousal open work permits, partner visas, and marriage-based sponsorship.',
        'description' => 'Spouse and partner visa applications undergo thorough scrutiny regarding relationship genuineness and financial support. Global Era helps couples organize clear relationship timelines, joint documents, and complete sponsorship filings.',
        'image' => ge_image('assets/images/services/spouse-visa.webp', 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/family-banner.webp', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-heart-fill',
        'official_source' => 'IRCC / UKVI / Home Affairs Partner Routes',
        'fees_processing' => 'Set by the destination country’s immigration authority.',
        'benefits' => [
            'Detailed relationship-evidence organization',
            'Support for Spousal Open Work Permits (SOWP) where eligible',
            'Accurate form preparation and submission review'
        ],
        'eligibility' => [
            'Legally married spouse or qualifying common-law/de facto partner',
            'Eligible sponsor (citizen, PR, or qualifying student/worker)',
            'Genuine relationship evidence and admissibility'
        ],
        'documents' => [
            'Marriage certificate and passports',
            'Joint financial, lease, travel, and communication evidence',
            'Sponsor status, income/tax documents, and PCC/medicals'
        ],
        'process' => [
            'Eligibility & route verification',
            'Relationship evidence curation',
            'Application filing & biometrics',
            'Decision & arrival readiness'
        ],
        'faqs' => [
            ['q' => 'What proves a genuine relationship?', 'a' => 'Authorities typically review marriage certificates, joint bank accounts or leases, shared travel history, photographs, and correspondence.']
        ],
        'meta_title' => 'Spouse & Partner Visa Services | Global Era',
        'meta_description' => 'Spouse visa, partner sponsorship, and spousal open work permit guidance with Global Era.',
        'meta_keywords' => 'Spouse Visa, SOWP, Partner Visa, Global Era'
    ],
    [
        'id' => 8,
        'slug' => 'super-visa',
        'title' => 'Super Visa',
        'short_description' => 'Multi-entry long-stay visa assistance for parents and grandparents of Canadian citizens and PRs.',
        'description' => 'Canada’s Super Visa allows eligible parents and grandparents of Canadian citizens and permanent residents to visit their families for extended stays. Global Era assists with LICO income verification, qualifying medical insurance documentation, and TRV Super Visa filing.',
        'image' => ge_image('assets/images/services/super-visa.webp', 'https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/family-banner.webp', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-house-heart-fill',
        'official_source' => 'IRCC Parent and Grandparent Super Visa — canada.ca',
        'fees_processing' => 'IRCC TRV and biometric fees apply; private medical insurance is required.',
        'benefits' => [
            'Extended stay per visit (up to 5 years per entry under current IRCC rules)',
            'Multiple-entry validity up to 10 years (or passport expiry)',
            'Year-round application availability without lottery caps'
        ],
        'eligibility' => [
            'Parent or grandparent of a Canadian citizen or permanent resident',
            'Host meets IRCC Low Income Cut-Off (LICO) minimum necessary income',
            'Qualifying private health insurance policy for at least 1 year',
            'Upfront immigration medical examination'
        ],
        'documents' => [
            'Signed letter of invitation from child/grandchild in Canada',
            'Host’s Notice of Assessment (NOA) / T4 and proof of relationship',
            'Proof of qualifying medical insurance and upfront medical exam'
        ],
        'process' => [
            'LICO & eligibility verification',
            'Medical insurance & upfront medical coordination',
            'IRCC Super Visa filing & biometrics',
            'Passport stamping & travel prep'
        ],
        'faqs' => [
            ['q' => 'What is the difference between a Visitor Visa and a Super Visa?', 'a' => 'A standard visitor visa generally permits stays up to 6 months per visit, whereas a Super Visa allows parents and grandparents to stay up to 5 years at a time.']
        ],
        'meta_title' => 'Canada Super Visa Services | Global Era',
        'meta_description' => 'Guidance for Canada Parent and Grandparent Super Visa applications with Global Era.',
        'meta_keywords' => 'Super Visa, Canada Super Visa, Parents Visa, Global Era'
    ]
];

// -----------------------------------------------------------------------------
// 5. POPULAR COUNTRIES
// -----------------------------------------------------------------------------
$geData['countries'] = [
    [
        'id' => 1,
        'slug' => 'canada',
        'name' => 'Canada',
        'flag' => '🇨🇦',
        'flag_code' => 'ca',
        'short_description' => 'Top-ranked universities, co-op work terms, and structured PR pathways.',
        'description' => 'Canada is one of the world’s most welcoming destinations for international students and skilled professionals, offering globally respected degrees, safe cities, and transparent immigration streams.',
        'image' => ge_image('assets/images/countries/canada.webp', 'https://images.unsplash.com/photo-1517935706615-2717063c2225?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/canada-banner.webp', 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['Post-Graduation Work Permit (PGWP)', 'Express Entry & PNP Pathways', 'Multicultural Campuses', 'Co-op & Internship Programs'],
        'intakes' => 'September (Fall), January (Winter), May (Summer)',
        'popular_programs' => ['Computer Science & AI', 'Business & Supply Chain', 'Engineering', 'Healthcare & Nursing'],
        'meta_title' => 'Study & Immigrate to Canada | Global Era',
        'meta_description' => 'Explore study, work, and permanent residency opportunities in Canada with Global Era.'
    ],
    [
        'id' => 2,
        'slug' => 'australia',
        'name' => 'Australia',
        'flag' => '🇦🇺',
        'flag_code' => 'au',
        'short_description' => 'Globally ranked Group of Eight universities and skilled migration opportunities.',
        'description' => 'Australia combines academic excellence with an enviable quality of life, offering post-study work rights and demand-driven skilled migration programs.',
        'image' => ge_image('assets/images/countries/australia.webp', 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/australia-banner.webp', 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['Group of Eight Universities', 'Subclass 485 Post-Study Work', 'Skilled Migration (189/190/491)', 'High Quality of Life'],
        'intakes' => 'February (Semester 1), July (Semester 2), November (Select)',
        'popular_programs' => ['Data Science & IT', 'Accounting & Finance', 'Civil & Mining Engineering', 'Public Health'],
        'meta_title' => 'Study & Immigrate to Australia | Global Era',
        'meta_description' => 'Explore Australian universities, student visas, and skilled migration with Global Era.'
    ],
    [
        'id' => 3,
        'slug' => 'united-kingdom',
        'name' => 'United Kingdom',
        'flag' => '🇬🇧',
        'flag_code' => 'gb',
        'short_description' => '1-year Master’s degrees, Russell Group institutions, and Graduate Route.',
        'description' => 'Home to some of the oldest and most prestigious universities in the world, the UK offers accelerated degree timelines and post-study work opportunities.',
        'image' => ge_image('assets/images/countries/uk.webp', 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/study-uk-banner.webp', 'https://images.unsplash.com/photo-1526129318478-62ed807ebdf9?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['1-Year Master’s Programs', 'UK Graduate Route', 'Russell Group Excellence', 'Global Financial & Tech Hub'],
        'intakes' => 'September / October (Main), January / February',
        'popular_programs' => ['Finance & FinTech', 'Law & Policy', 'Artificial Intelligence', 'Architecture & Design'],
        'meta_title' => 'Study & Work in the UK | Global Era',
        'meta_description' => 'Discover UK university admissions, Student Route, and Skilled Worker guidance with Global Era.'
    ],
    [
        'id' => 4,
        'slug' => 'united-states',
        'name' => 'United States',
        'flag' => '🇺🇸',
        'flag_code' => 'us',
        'short_description' => 'World-leading research universities, flexible curricula, and STEM OPT.',
        'description' => 'The United States offers unmatched academic breadth, cutting-edge research labs, and career opportunities across global technology, finance, and life sciences.',
        'image' => ge_image('assets/images/countries/usa.webp', 'https://images.unsplash.com/photo-1485738422979-f5c462d49f74?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/study-usa-banner.webp', 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['STEM OPT Extension', 'Top Research Funding', 'Flexible Majors', 'Merit Scholarships & Assistantships'],
        'intakes' => 'August / September (Fall), January (Spring)',
        'popular_programs' => ['Computer Science', 'Biotechnology', 'MBA & Analytics', 'Electrical Engineering'],
        'meta_title' => 'Study in the United States | Global Era',
        'meta_description' => 'US university admissions and F-1 visa guidance with Global Era.'
    ],
    [
        'id' => 5,
        'slug' => 'germany',
        'name' => 'Germany',
        'flag' => '🇩🇪',
        'flag_code' => 'de',
        'short_description' => 'Low-tuition public universities, Opportunity Card, and EU Blue Card.',
        'description' => 'Europe’s largest economy offers tuition-free or low-fee public education and streamlined skilled-worker immigration via the EU Blue Card and Opportunity Card.',
        'image' => ge_image('assets/images/countries/germany.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/germany-banner.webp', 'https://images.unsplash.com/photo-1599946347371-68eb71b16afc?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['Public University Tuition Advantage', '18-Month Job-Seeker Permit', 'Opportunity Card', 'Engineering & Industry 4.0'],
        'intakes' => 'October (Winter), April (Summer)',
        'popular_programs' => ['Mechanical & Automotive Engineering', 'Data Analytics', 'Renewable Energy', 'Management'],
        'meta_title' => 'Study & Work in Germany | Global Era',
        'meta_description' => 'Explore German public universities, Opportunity Card, and EU Blue Card with Global Era.'
    ],
    [
        'id' => 6,
        'slug' => 'new-zealand',
        'name' => 'New Zealand',
        'flag' => '🇳🇿',
        'flag_code' => 'nz',
        'short_description' => 'Safe, student-friendly nation with globally ranked state universities.',
        'description' => 'New Zealand’s eight state-funded universities rank among the top globally, offering practical learning and post-study work opportunities in a scenic, welcoming setting.',
        'image' => ge_image('assets/images/countries/new-zealand.webp', 'https://images.unsplash.com/photo-1507699622108-4be3abd695ad?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/nz-banner.webp', 'https://images.unsplash.com/photo-1469521669194-babb45599def?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['8 State-Funded Universities', 'Post-Study Work Visa', 'Safe & Scenic Lifestyle', 'Applied Research Focus'],
        'intakes' => 'February (Semester 1), July (Semester 2)',
        'popular_programs' => ['Agri-Science & Sustainability', 'IT & Cybersecurity', 'Hospitality & Tourism', 'Construction Management'],
        'meta_title' => 'Study in New Zealand | Global Era',
        'meta_description' => 'Discover New Zealand study abroad and visa guidance with Global Era.'
    ],
    [
        'id' => 7,
        'slug' => 'france',
        'name' => 'France',
        'flag' => '🇫🇷',
        'flag_code' => 'fr',
        'short_description' => 'Renowned Grandes Écoles, business schools, and Schengen access.',
        'description' => 'France is a premier European hub for management, luxury, engineering, and arts education, offering English-taught programs and post-study stay-back options.',
        'image' => ge_image('assets/images/countries/france.webp', 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/europe-banner.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['Triple-Accredited Business Schools', 'Campus France Support', 'Schengen Mobility', 'Rich Cultural Heritage'],
        'intakes' => 'September (Main), January (Spring)',
        'popular_programs' => ['Luxury Brand Management', 'MBA & Finance', 'Aerospace Engineering', 'Culinary & Hospitality'],
        'meta_title' => 'Study in France | Global Era',
        'meta_description' => 'Explore French universities, Grandes Écoles, and Campus France visa support with Global Era.'
    ],
    [
        'id' => 8,
        'slug' => 'ireland',
        'name' => 'Ireland',
        'flag' => '🇮🇪',
        'flag_code' => 'ie',
        'short_description' => 'Europe’s English-speaking tech & pharma hub with post-study stay-back.',
        'description' => 'Ireland hosts European headquarters for leading global technology and pharmaceutical corporations, making it a strategic English-speaking destination for higher education.',
        'image' => ge_image('assets/images/countries/ireland.webp', 'https://images.unsplash.com/photo-1590089415225-401ed6f9db8e?auto=format&fit=crop&w=600&q=80'),
        'banner' => ge_image('assets/images/banners/europe-banner.webp', 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1920&q=80'),
        'highlights' => ['English-Speaking EU Country', '2-Year Master’s Stay-Back', 'Tech & Pharma Career Hub', '1-Year Master’s Degrees'],
        'intakes' => 'September (Main), January (Select)',
        'popular_programs' => ['Cloud Computing & AI', 'Pharmaceutical Sciences', 'Business Analytics', 'FinTech'],
        'meta_title' => 'Study in Ireland | Global Era',
        'meta_description' => 'Explore Irish universities and student visa guidance with Global Era.'
    ]
];

// -----------------------------------------------------------------------------
// 6. LANGUAGE COACHING PROGRAMS
// -----------------------------------------------------------------------------
$geData['coaching_programs'] = [
    [
        'id' => 1,
        'slug' => 'ielts',
        'title' => 'IELTS Coaching',
        'short_description' => 'Academic & General Training preparation with structured mock tests and speaking feedback.',
        'description' => 'The International English Language Testing System (IELTS) is widely accepted for university admissions and skilled migration across Canada, Australia, the UK, New Zealand, and Europe. Our structured coaching focuses on Listening, Reading, Writing, and Speaking band descriptors.',
        'image' => ge_image('assets/images/coaching/ielts.webp', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/coaching-banner.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-chat-square-text',
        'official_source' => 'IELTS Official — ielts.org',
        'benefits' => [
            'Separate tracks for IELTS Academic and IELTS General Training',
            'One-on-one Speaking mock interviews with rubric-based feedback',
            'Task 1 & Task 2 Writing evaluation and grammar refinement',
            'Full-length timed practice tests'
        ],
        'eligibility' => ['Open to students and skilled migration applicants', 'Baseline diagnostic assessment recommended before batch placement'],
        'documents' => ['Valid passport (required for official IELTS exam registration)'],
        'process' => ['Diagnostic level check', 'Module-wise strategy sessions', 'Timed mock tests & writing reviews', 'Exam readiness & booking guidance'],
        'faqs' => [['q' => 'Academic vs. General Training — which should I take?', 'a' => 'IELTS Academic is for university admissions, while IELTS General Training is typically required for skilled migration (such as Canada Express Entry).']],
        'meta_title' => 'IELTS Coaching | Global Era',
        'meta_description' => 'Structured IELTS Academic and General Training preparation at Global Era.'
    ],
    [
        'id' => 2,
        'slug' => 'pte',
        'title' => 'PTE Coaching',
        'short_description' => 'Computer-based Pearson Test of English training focused on scoring mechanics and fluency.',
        'description' => 'PTE Academic is a fast, computer-delivered English test accepted by universities worldwide and by immigration authorities in Australia, New Zealand, and Canada (PTE Core for IRCC). Our coaching trains you on integrated tasks, pronunciation, and time management.',
        'image' => ge_image('assets/images/coaching/pte.webp', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/coaching-banner.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-laptop',
        'official_source' => 'Pearson PTE — pearsonpte.com',
        'benefits' => [
            'Targeted practice for Speaking & Writing, Reading, and Listening',
            'Strategies for Read Aloud, Repeat Sentence, and Summarize Written Text',
            'Simulated computer-based mock exams'
        ],
        'eligibility' => ['Suitable for study abroad and migration applicants', 'Basic computer familiarity'],
        'documents' => ['Valid passport for official Pearson exam registration'],
        'process' => ['Baseline mock test', 'Task-specific templates & fluency drills', 'Full-length scored simulations', 'Exam day readiness'],
        'faqs' => [['q' => 'How quickly are PTE results available?', 'a' => 'Pearson typically delivers PTE Academic scores within 48 hours of taking the test.']],
        'meta_title' => 'PTE Coaching | Global Era',
        'meta_description' => 'Prepare for PTE Academic and PTE Core with Global Era coaching.'
    ],
    [
        'id' => 3,
        'slug' => 'toefl',
        'title' => 'TOEFL Coaching',
        'short_description' => 'Focused TOEFL iBT preparation for North American and global university admissions.',
        'description' => 'TOEFL iBT is a premier academic English assessment recognized by thousands of universities in the United States, Canada, Europe, and Asia. Our coaching builds academic note-taking, integrated speaking, and essay-writing precision.',
        'image' => ge_image('assets/images/coaching/toefl.webp', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/coaching-banner.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-journal-check',
        'official_source' => 'ETS TOEFL — ets.org/toefl',
        'benefits' => [
            'Aligned with the updated streamlined TOEFL iBT format',
            'Academic lecture note-taking and integrated speaking drills',
            'Writing for an Academic Discussion task practice'
        ],
        'eligibility' => ['Ideal for undergraduate, graduate, and PhD applicants'],
        'documents' => ['Valid passport for ETS registration'],
        'process' => ['Diagnostic assessment', 'Section-by-section skill building', 'Timed practice exams', 'Score review'],
        'faqs' => [['q' => 'Is TOEFL accepted in Canada and the UK as well as the US?', 'a' => 'Yes, TOEFL iBT is widely accepted by universities across the US, Canada, UK, Australia, and Europe.']],
        'meta_title' => 'TOEFL iBT Coaching | Global Era',
        'meta_description' => 'Master TOEFL iBT for international university admissions with Global Era.'
    ],
    [
        'id' => 4,
        'slug' => 'duolingo',
        'title' => 'Duolingo English Test',
        'short_description' => 'Adaptive, convenient online English proficiency preparation for participating universities.',
        'description' => 'The Duolingo English Test (DET) is an accessible, computer-adaptive exam taken from home and accepted by thousands of universities worldwide. Global Era helps candidates master adaptive item types, photo descriptions, and interactive reading/listening.',
        'image' => ge_image('assets/images/coaching/duolingo.webp', 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=800&q=80'),
        'banner' => ge_image('assets/images/banners/coaching-banner.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1920&q=80'),
        'icon' => 'bi-headphones',
        'official_source' => 'Duolingo English Test — englishtest.duolingo.com',
        'benefits' => [
            'Training for adaptive question difficulty and time-boxed prompts',
            'Speaking & Writing sample preparation',
            'Environment & proctoring compliance checklist'
        ],
        'eligibility' => ['Applicants targeting DET-accepting universities'],
        'documents' => ['Valid government ID/passport for test verification'],
        'process' => ['Practice test calibration', 'Vocabulary & adaptive drills', 'Speaking/writing sample coaching', 'Official test setup check'],
        'faqs' => [['q' => 'Can I use DET for visa applications everywhere?', 'a' => 'Check your target university and destination visa rules—some immigration authorities still specify IELTS, PTE, or TOEFL.']],
        'meta_title' => 'Duolingo English Test (DET) Coaching | Global Era',
        'meta_description' => 'Prepare for the Duolingo English Test with Global Era.'
    ]
];

// -----------------------------------------------------------------------------
// 7. BLOGS
// -----------------------------------------------------------------------------
$geData['blogs'] = [
    [
        'id' => 1,
        'slug' => 'how-to-choose-the-right-country-for-higher-education',
        'category' => 'Study Abroad',
        'date' => 'December 12, 2026',
        'author' => 'Global Era Editorial Team',
        'title' => 'How to Choose the Right Country for Higher Education',
        'excerpt' => 'Compare tuition structures, post-study work rights, language requirements, and career ecosystems before committing to a study destination.',
        'image' => ge_image('assets/images/blogs/blog-1.webp', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=80'),
        'content' => '<p>Selecting the right study destination is one of the most consequential decisions in your academic journey. Rather than following generic trends, evaluate each country against four practical pillars: academic alignment, total cost of attendance, post-study work policies, and long-term career fit.</p><h4>1. Program & Curriculum Structure</h4><p>If you want a 1-year intensive Master’s degree, the UK and Ireland offer significant time savings. If you prefer co-op work terms or research assistantships, Canada and the United States provide strong options. For low-tuition public engineering and STEM tracks, Germany stands out.</p><h4>2. Financial Planning & Scholarships</h4><p>Look beyond tuition fees to living expenses, mandatory health insurance, and blocked-account or GIC requirements. Factor in merit scholarships and part-time work regulations published by official immigration portals.</p><h4>3. Post-Study Work Opportunities</h4><p>Review current post-study work permit durations—such as Canada’s PGWP, Australia’s Subclass 485, the UK Graduate Route, and US STEM OPT—to ensure your degree aligns with your career timeline.</p>',
        'meta_title' => 'How to Choose the Right Country for Higher Education | Global Era',
        'meta_description' => 'A practical framework to compare study abroad destinations by cost, curriculum, and post-study opportunities.'
    ],
    [
        'id' => 2,
        'slug' => 'understanding-the-student-visa-application-process',
        'category' => 'Visa Guide',
        'date' => 'December 05, 2026',
        'author' => 'Global Era Editorial Team',
        'title' => 'Understanding the Student Visa Application Process',
        'excerpt' => 'From receiving your offer letter to biometrics and pre-departure checks, learn what immigration officers look for in a student visa file.',
        'image' => ge_image('assets/images/blogs/blog-2.webp', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80'),
        'content' => '<p>Once you receive an admission offer from an accredited university, the student visa stage begins. Every country has its own terminology—LOA and PAL in Canada, CoE and Genuine Student in Australia, I-20 in the USA, and CAS in the UK—but the core principles remain consistent.</p><h4>Clear Academic Progression</h4><p>Explain logically why you selected the program and how it builds on your prior education or work experience.</p><h4>Transparent Financial Documentation</h4><p>Ensure tuition deposits, bank statements, education loans, or blocked accounts meet the exact official threshold and holding-period rules.</p><h4>Timely Filing & Biometrics</h4><p>Submit complete, accurate forms well ahead of your intake date and attend biometrics or visa interviews promptly.</p>',
        'meta_title' => 'Understanding the Student Visa Application Process | Global Era',
        'meta_description' => 'Step-by-step overview of student visa requirements, financial proofs, and SOP best practices.'
    ],
    [
        'id' => 3,
        'slug' => 'essential-documents-for-studying-abroad',
        'category' => 'Checklist',
        'date' => 'November 24, 2026',
        'author' => 'Global Era Editorial Team',
        'title' => 'Essential Documents for Studying Abroad',
        'excerpt' => 'Organize your academic transcripts, passport, language scorecards, SOP, LORs, and financial proofs without last-minute stress.',
        'image' => ge_image('assets/images/blogs/blog-3.webp', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1200&q=80'),
        'content' => '<p>Missing or inconsistent documents are one of the most common reasons for admission and visa delays. Preparing a verified digital and physical dossier early saves weeks during peak intake cycles.</p><ul><li><strong>Identity:</strong> Valid passport with sufficient validity beyond your intended course end date.</li><li><strong>Academics:</strong> Mark sheets, degree/provisional certificates, and official transcripts.</li><li><strong>Tests:</strong> IELTS, PTE, TOEFL, DET, and GRE/GMAT/SAT scorecards where required.</li><li><strong>Application Essays:</strong> Tailored Statement of Purpose (SOP) and Letters of Recommendation (LORs).</li><li><strong>Financials:</strong> Liquid bank statements, education loan sanction letters, GIC, or sponsor affidavits.</li></ul>',
        'meta_title' => 'Essential Documents for Studying Abroad | Global Era',
        'meta_description' => 'Complete document checklist for international university admissions and student visas.'
    ],
    [
        'id' => 4,
        'slug' => 'preparing-for-ielts-and-pte',
        'category' => 'Coaching',
        'date' => 'November 15, 2026',
        'author' => 'Global Era Editorial Team',
        'title' => 'Preparing for IELTS and PTE: Choosing the Right Test',
        'excerpt' => 'Understand the format differences between IELTS and PTE Academic so you can select the exam that best matches your strengths.',
        'image' => ge_image('assets/images/blogs/blog-4.webp', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80'),
        'content' => '<p>Both IELTS and PTE Academic are globally respected English proficiency exams, yet their testing experiences differ significantly. IELTS offers an in-person or video-call Speaking interview with a certified examiner, while PTE is 100% computer-delivered with automated scoring.</p><p>Before booking your exam, confirm which test (and minimum band/score) is accepted by both your target university and the destination country’s immigration authority.</p>',
        'meta_title' => 'Preparing for IELTS and PTE | Global Era',
        'meta_description' => 'Compare IELTS and PTE formats and preparation strategies with Global Era.'
    ]
];

// -----------------------------------------------------------------------------
// 8. TESTIMONIALS (Clearly Identified Placeholder Content for Development)
// -----------------------------------------------------------------------------
$geData['testimonials'] = [
    [
        'name' => 'Aarav Sharma (Sample Profile)',
        'destination' => 'Study in Canada',
        'rating' => 5,
        'image' => ge_image('assets/images/testimonials/student-1.webp', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80'),
        'quote' => 'Sample placeholder review: The counselling team helped me shortlist colleges, organize my financial documents, and prepare a clear Statement of Purpose.'
    ],
    [
        'name' => 'Priya Nair (Sample Profile)',
        'destination' => 'Study in Australia',
        'rating' => 5,
        'image' => ge_image('assets/images/testimonials/student-2.webp', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80'),
        'quote' => 'Sample placeholder review: Every step from CoE to Genuine Student documentation and visa filing was explained transparently without unrealistic promises.'
    ],
    [
        'name' => 'Rohan Verma (Sample Profile)',
        'destination' => 'Germany Opportunity Card',
        'rating' => 5,
        'image' => ge_image('assets/images/testimonials/student-3.webp', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'),
        'quote' => 'Sample placeholder review: Clear guidance on Anabin degree recognition and embassy checklist preparation made the process smooth and stress-free.'
    ],
    [
        'name' => 'Sneha Patel (Sample Profile)',
        'destination' => 'Study in United Kingdom',
        'rating' => 5,
        'image' => ge_image('assets/images/testimonials/student-4.webp', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80'),
        'quote' => 'Sample placeholder review: Their mock credibility interviews and CAS document checks gave me real confidence before my UK Student Route submission.'
    ]
];

// -----------------------------------------------------------------------------
// 9. UNIVERSITIES (Verified Public Institutions — Independent Guidance Only)
// -----------------------------------------------------------------------------
$geData['universities'] = [
    ['name' => 'University of Toronto', 'country' => 'Canada', 'city' => 'Toronto, ON'],
    ['name' => 'University of British Columbia', 'country' => 'Canada', 'city' => 'Vancouver, BC'],
    ['name' => 'University of Melbourne', 'country' => 'Australia', 'city' => 'Melbourne, VIC'],
    ['name' => 'UNSW Sydney', 'country' => 'Australia', 'city' => 'Sydney, NSW'],
    ['name' => 'University of Manchester', 'country' => 'United Kingdom', 'city' => 'Manchester, UK'],
    ['name' => 'University of Edinburgh', 'country' => 'United Kingdom', 'city' => 'Edinburgh, UK'],
    ['name' => 'Technical University of Munich', 'country' => 'Germany', 'city' => 'Munich, DE'],
    ['name' => 'University of Auckland', 'country' => 'New Zealand', 'city' => 'Auckland, NZ'],
    ['name' => 'Trinity College Dublin', 'country' => 'Ireland', 'city' => 'Dublin, IE'],
    ['name' => 'Arizona State University', 'country' => 'United States', 'city' => 'Tempe, AZ']
];

// -----------------------------------------------------------------------------
// 10. FAQS
// -----------------------------------------------------------------------------
$geData['faqs'] = [
    [
        'q' => 'How do I know which country or visa category is right for me?',
        'a' => 'Book a free preliminary consultation with Global Era. Our counsellors review your academic background, work experience, language scores, and budget to outline realistic study, work, or immigration pathways.'
    ],
    [
        'q' => 'Does Global Era guarantee visa or admission approval?',
        'a' => 'No. Admission decisions are made exclusively by universities, and visa decisions are made exclusively by government immigration authorities. We ensure your application is complete, accurate, and aligned with official guidelines.'
    ],
    [
        'q' => 'What documents are generally required for studying abroad?',
        'a' => 'Typically you will need a valid passport, academic transcripts and certificates, language proficiency scores (IELTS/PTE/TOEFL/DET), a Statement of Purpose, Letters of Recommendation, and verifiable financial proof.'
    ],
    [
        'q' => 'When should I start preparing for an upcoming university intake?',
        'a' => 'We recommend starting 8 to 12 months before your target intake so you have ample time for language testing, university applications, scholarship deadlines, and visa processing.'
    ],
    [
        'q' => 'Do you offer IELTS, PTE, and TOEFL coaching?',
        'a' => 'Yes. Global Era offers structured preparation modules, mock tests, and speaking/writing feedback for IELTS, PTE, TOEFL, and Duolingo English Test.'
    ],
    [
        'q' => 'Is the online eligibility assessment a final visa decision?',
        'a' => 'No. Our online eligibility form provides a preliminary profile review only and is not a guarantee of visa approval or an official government assessment.'
    ]
];

// -----------------------------------------------------------------------------
// 11. EVENTS (Sample Schedule Placeholders)
// -----------------------------------------------------------------------------
$geData['events'] = [
    [
        'title' => 'Global Study Abroad Info Session — Canada, UK & Australia',
        'date' => 'Upcoming Monthly Session',
        'mode' => 'Online Webinar & In-Office',
        'description' => 'An interactive overview of upcoming intakes, scholarship timelines, and student visa documentation.'
    ],
    [
        'title' => 'Germany & Europe Higher Education Workshop',
        'date' => 'Upcoming Monthly Session',
        'mode' => 'Online Webinar',
        'description' => 'Learn about public university applications, APS certification, blocked accounts, and English-taught STEM programs.'
    ],
    [
        'title' => 'Skilled Migration & Express Entry Readiness Briefing',
        'date' => 'Upcoming Monthly Session',
        'mode' => 'Online Webinar',
        'description' => 'Understand ECA, NOC alignment, language benchmarks, and provincial nomination pathways.'
    ]
];

// -----------------------------------------------------------------------------
// 12. GALLERY
// -----------------------------------------------------------------------------
$geData['gallery'] = [
    [
        'title' => 'One-on-One Student Counselling',
        'category' => 'Counselling',
        'image' => ge_image('assets/images/gallery/gallery-1.webp', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80')
    ],
    [
        'title' => 'International University Campus',
        'category' => 'Campuses',
        'image' => ge_image('assets/images/gallery/gallery-2.webp', 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=900&q=80')
    ],
    [
        'title' => 'Graduation Milestone',
        'category' => 'Students',
        'image' => ge_image('assets/images/gallery/gallery-3.webp', 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80')
    ],
    [
        'title' => 'IELTS & PTE Preparation Session',
        'category' => 'Coaching',
        'image' => ge_image('assets/images/gallery/gallery-4.webp', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=900&q=80')
    ],
    [
        'title' => 'Pre-Departure Travel Readiness',
        'category' => 'Travel',
        'image' => ge_image('assets/images/gallery/gallery-5.webp', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=80')
    ],
    [
        'title' => 'Global Career Opportunities',
        'category' => 'Professionals',
        'image' => ge_image('assets/images/gallery/gallery-6.webp', 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=80')
    ]
];
