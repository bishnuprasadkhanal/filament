<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Service;

class UpdatedServicesSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing services
        Service::query()->delete();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::transaction(function () {
            // Main service categories
            $services = [
                // Test Preparation
                [
                    'name' => 'Test Preparation',
                    'slug' => 'test-preparation',
                    'description' => '<p>Comprehensive test preparation services for all major English proficiency and standardized tests. Our expert instructors provide personalized coaching to help you achieve your target scores.</p>',
                    'icon' => 'fas fa-graduation-cap',
                ],
                // Counseling & Migration
                [
                    'name' => 'Counseling & Migration',
                    'slug' => 'counseling-migration',
                    'description' => '<p>Comprehensive visa solutions for students, professionals, entrepreneurs, and families—tailored to your goals.</p>',
                    'icon' => 'fas fa-handshake',
                ],
                // Visa Services
                [
                    'name' => 'Visa Services',
                    'slug' => 'visa-services',
                    'description' => '<p>Complete visa application support for students, professionals, and families. We handle all aspects of the visa process to ensure successful outcomes.</p>',
                    'icon' => 'fas fa-passport',
                ],
                // Health Insurance
                [
                    'name' => 'Health Insurance',
                    'slug' => 'health-insurance',
                    'description' => '<p>Secure your health while studying or living abroad with trusted global insurance partners. We provide international students, skilled workers, and migrants with access to comprehensive health insurance plans tailored to visa and residency requirements. Our partnerships with top-tier providers ensure quality coverage, peace of mind, and smooth visa processing.</p>',
                    'icon' => 'fas fa-shield-alt',
                ],
                // Payment Services
                [
                    'name' => 'Payment Partner -    I-Cash',
                    'slug' => 'payment-partner-icash',
                    'description' => '<p>Licensed payment services through I-Cash (Licensed by Nepal Rastra Bank) for secure international transactions and fee payments.</p>',
                    'icon' => 'fas fa-credit-card',
                ],
                // IT Services
                [
                    'name' => 'IT Services',
                    'slug' => 'it-services',
                    'description' => '<p>Professional IT services including website development, digital solutions, and technical support for educational institutions and businesses.</p>',
                    'icon' => 'fas fa-laptop',
                ],
                // Travel & Ticketing
                [
                    'name' => 'Travel & Ticketing Partner',
                    'slug' => 'travel-ticketing-partner',
                    'description' => '<p>Complete travel and ticketing services for students and professionals. We help you find the best flight deals and travel arrangements.</p>',
                    'icon' => 'fas fa-plane',
                ],
            ];

            // Create main services with UUID
            foreach ($services as $serviceData) {
                $service = Service::create(array_merge($serviceData, ['uuid' => \Illuminate\Support\Str::uuid()]));

                // Add sub-services based on the main service
                if ($service->slug === 'test-preparation') {
                    $this->createTestPrepSubServices($service->id);
                } elseif ($service->slug === 'visa-services') {
                    $this->createVisaSubServices($service->id);
                } elseif ($service->slug === 'counseling-migration') {
                    $this->createCounselingSubServices($service->id);
                } elseif ($service->slug === 'health-insurance') {
                    $this->createHealthInsuranceSubServices($service->id);
                }
            }
        });
    }


    private function createTestPrepSubServices($parentId)
    {
        $testPrepServices = [
            [
                'parent_id' => $parentId,
                'name' => 'IELTS',
                'slug' => 'ielts',
                'description' => '<p><strong>IELTS (International English Language Testing System)</strong></p>
                <p><strong>Types:</strong> Academic & General Training</p>
                <p><strong>Formats:</strong></p>
                <ul>
                    <li>Paper-Based: Listening on paper, 10 min answer transfer</li>
                    <li>Computer-Based: Entirely digital; same speaking format (face-to-face)</li>
                </ul>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Listening: 4 sections, 40 questions (30 min + 10 min transfer for paper)</li>
                    <li>Reading: 3 sections, 40 questions (60 min)</li>
                    <li>Writing: Task 1 (graph/letter), Task 2 (essay) (60 min)</li>
                    <li>Speaking: 3 parts, face-to-face (11–14 min)</li>
                </ul>
                <p><strong>Total Score:</strong> 0–9 band (averaged across Listening, Reading, Writing, Speaking)</p>
                <p><strong>Duration:</strong> ~2 hr 45 min (speaking may be scheduled separately)</p>
                <p><strong>Results:</strong></p>
                <ul>
                    <li>Computer-Based: 3–5 days</li>
                    <li>Paper-Based: 13 calendar days</li>
                </ul>
                <p><strong>2025 Test Dates & Result Samples for July:</strong></p>
                <ul>
                    <li>5 July → results 18 July</li>
                    <li>11 July → results 23 July</li>
                    <li>18 July → results 1 August</li>
                    <li>26 July → results 8 August</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'PTE',
                'slug' => 'pte',
                'description' => '<p><strong>PTE Academic (Pearson Test of English)</strong></p>
                <p><strong>Format:</strong> Fully computer-based</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Speaking & Writing: 54–67 min (read aloud, describe image, essay, etc.)</li>
                    <li>Reading: 29–30 min (multiple choice, reordering, fill blanks)</li>
                    <li>Listening: 30–43 min (summaries, dictation, etc.)</li>
                </ul>
                <p><strong>Total Score:</strong> 10–90 (overall and per skill)</p>
                <p><strong>Duration:</strong> ~2 hr 15 min (reduced from ~3 hrs)</p>
                <p><strong>Scoring:</strong> AI + human reviewers (Describe Image & Retell Lecture tasks)</p>
                <p><strong>Results:</strong></p>
                <ul>
                    <li>Most scores within 24–48 hours, often same day</li>
                    <li>Occasionally take up to 5 business days</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'TOEFL iBT',
                'slug' => 'toefl',
                'description' => '<p><strong>TOEFL iBT (Internet-Based)</strong></p>
                <p><strong>Format:</strong> Test-center & Home Edition (adaptive to launch Jan 2026 for Reading/Listening)</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Reading: ~35 min, 20 Qs</li>
                    <li>Listening: ~36 min, 28 Qs</li>
                    <li>Speaking: ~16 min, 4 tasks</li>
                    <li>Writing: ~29 min (integrated + academic discussion)</li>
                </ul>
                <p><strong>Total Score:</strong> 0–120 (30 per section)</p>
                <p><strong>Duration:</strong> Less than 2 hours (significantly shortened)</p>
                <p><strong>Results:</strong></p>
                <ul>
                    <li>Unofficial Reading/Listening scores: immediate in test center</li>
                    <li>Full official results: within 4–8 days, but faster ≤ 72 hours possible</li>
                </ul>
                <p><strong>Other Updates:</strong></p>
                <ul>
                    <li>AI identity verification & improved home-test support since May 2025</li>
                    <li>CEFR-aligned scoring and updated content</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Duolingo English Test',
                'slug' => 'duolingo',
                'description' => '<p><strong>Duolingo English Test</strong></p>
                <p><strong>Format:</strong> Fully adaptive, online-at-home</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Adaptive questions (listening, reading, speaking, writing)</li>
                    <li>10 min Video Interview + Writing Sample (sent to institutions)</li>
                </ul>
                <p><strong>Total Score:</strong> 10–160</p>
                <p><strong>Duration:</strong> ~60 min</p>
                <p><strong>Scoring:</strong> Automatic + four subscores (Literacy, Comprehension, Conversation, Production)</p>
                <p><strong>Results:</strong> Within 48 hours</p>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'GRE',
                'slug' => 'gre',
                'description' => '<p><strong>GRE General Test</strong></p>
                <p><strong>Format:</strong> Computer-based (test-center or online-proctored)</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Analytical Writing: 2 essays (60 min)</li>
                    <li>Verbal: 2 sections, 40 Qs, 60 min</li>
                    <li>Quant: 2 sections, 40 Qs, 70 min</li>
                    <li>Unscored/Research section included</li>
                </ul>
                <p><strong>Total Score:</strong> 260–340 (Verbal + Quant), AWA scored 0–6 separately</p>
                <p><strong>Duration:</strong> ~3 hr 45 min</p>
                <p><strong>Results:</strong></p>
                <ul>
                    <li>Unofficial Verbal/Quant scores: immediately</li>
                    <li>Official scores: 10–15 days</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'GMAT Focus Edition',
                'slug' => 'gmat',
                'description' => '<p><strong>GMAT Focus Edition</strong></p>
                <p><strong>Format:</strong> Computer-adaptive</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Quantitative Reasoning: 21 Qs (45 min)</li>
                    <li>Verbal Reasoning: 23 Qs (45 min)</li>
                    <li>Data Insights: 20 Qs (45 min)</li>
                    <li>No AWA or IR; 3 answers per section can be reviewed/edited</li>
                </ul>
                <p><strong>Total Score:</strong> 205–805</p>
                <p><strong>Duration:</strong> ~2 hr 15 min</p>
                <p><strong>Results:</strong></p>
                <ul>
                    <li>Unofficial total score: immediate</li>
                    <li>Official score: within 7 days</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'SAT',
                'slug' => 'sat',
                'description' => '<p><strong>SAT (Digital Format)</strong></p>
                <p><strong>Format:</strong> Bluebook-based digital adaptive exam (since March 2023/2024)</p>
                <p><strong>Test Sections:</strong></p>
                <ul>
                    <li>Reading & Writing: adaptive modules</li>
                    <li>Math: adaptive modules; includes graphing calculator</li>
                </ul>
                <p><strong>Total Score:</strong> 400–1600 (800 Math + 800 Reading & Writing)</p>
                <p><strong>Duration:</strong> 2 hr 14 min</p>
                <p><strong>Result Time:</strong> 2–8 days post-test</p>
                <p><strong>Notes:</strong></p>
                <ul>
                    <li>Digital adaptive format</li>
                    <li>Administered in testing centers using personal/tablet devices</li>
                </ul>',
                'icon' => 'fas fa-certificate',
            ],
        ];

        foreach ($testPrepServices as $service) {
            Service::create(array_merge($service, ['uuid' => \Illuminate\Support\Str::uuid()]));
        }
    }

    private function createVisaSubServices($parentId)
    {
        $visaServices = [
            [
                'parent_id' => $parentId,
                'name' => 'Student Visa',
                'slug' => 'student-visa',
                'description' => '<p>Full-service assistance for students applying to universities, colleges, and pathway programs abroad. Our services include document preparation, Statement of Purpose (SOP) and Genuine Temporary Entrant (GTE) drafting, financial documentation, and visa filing. We also provide pre-visa counseling and mock interview sessions to boost your confidence and chances of approval in countries like Australia, Canada, the UK, USA, and New Zealand.</p>',
                'icon' => 'fas fa-graduation-cap',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Work Permit',
                'slug' => 'work-permit',
                'description' => '<p>Guide you through the process of securing a work visa, whether it\'s employer-sponsored, part of a skilled occupation list, or a post-study work stream. We help with job offer verification, skill assessments, documentation requirements, and ensure your profile aligns with the immigration policies of your target country.</p>',
                'icon' => 'fas fa-briefcase',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Permanent Residency',
                'slug' => 'permanent-residency',
                'description' => '<p>Assist qualified applicants in obtaining Permanent Residency through various programs such as Skilled Independent Visas, State Nomination, Family Sponsorship, and Employer Nomination Schemes. From Expression of Interest (EOI) submissions to skills assessment, points calculation, and document compilation, we make the complex PR process manageable and transparent.</p>',
                'icon' => 'fas fa-home',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Business Immigration',
                'slug' => 'business-immigration',
                'description' => '<p>Specialized support for business and investment visas. This includes assistance with business plans, investment documentation, and meeting financial thresholds required by countries offering Investor Visas, Startup Visas, or Entrepreneur Programs. We help you establish a legal and sustainable path to residency through business innovation.</p>',
                'icon' => 'fas fa-chart-line',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Family Sponsorship',
                'slug' => 'family-sponsorship',
                'description' => '<p>Reunite with your loved ones through partner, spouse, parent, or dependent visas. Our visa specialists handle all aspects of family sponsorship, ensuring you meet relationship evidence requirements and comply with immigration law. We support both temporary and permanent family visa streams, making family migration stress-free and streamlined.</p>',
                'icon' => 'fas fa-users',
            ],
        ];

        foreach ($visaServices as $service) {
            Service::create(array_merge($service, ['uuid' => \Illuminate\Support\Str::uuid()]));
        }
    }

    private function createCounselingSubServices($parentId)
    {
        $counselingServices = [
            [
                'parent_id' => $parentId,
                'name' => 'Education Counseling',
                'slug' => 'education-counseling',
                'description' => '<p>Personalized guidance to help you choose the right educational institution and program based on your academic background, career goals, and preferences.</p>',
                'icon' => 'fas fa-book',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Career Guidance',
                'slug' => 'career-guidance',
                'description' => '<p>Professional career counseling to help you make informed decisions about your future career path and educational choices.</p>',
                'icon' => 'fas fa-compass',
            ],
        ];

        foreach ($counselingServices as $service) {
            Service::create(array_merge($service, ['uuid' => \Illuminate\Support\Str::uuid()]));
        }
    }

    private function createHealthInsuranceSubServices($parentId)
    {
        $healthServices = [
            [
                'parent_id' => $parentId,
                'name' => 'Allianz Care',
                'slug' => 'allianz-care',
                'description' => '<p>Globally trusted provider offering Overseas Student Health Cover (OSHC), Working Visa Health Insurance, and Family Plans. Allianz Care provides round-the-clock support, digital claims, and access to a wide network of hospitals and clinics.</p>',
                'icon' => 'fas fa-shield-alt',
            ],
            [
                'parent_id' => $parentId,
                'name' => 'Bupa Insurance',
                'slug' => 'bupa-insurance',
                'description' => '<p>Flexible and affordable coverage for students, working professionals, and visiting families. Known for fast claims processing and excellent customer service, Bupa’s OSHC and visitor insurance policies meet all immigration health requirements.</p>',
                'icon' => 'fas fa-heart',
            ],
        ];

        foreach ($healthServices as $service) {
            Service::create(array_merge($service, ['uuid' => \Illuminate\Support\Str::uuid()]));
        }
    }
}
