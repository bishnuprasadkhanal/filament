<?php

namespace Database\Seeders;

use App\Models\AboutCompany;
use App\Models\Blog;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\SubService;
use App\Models\Country;
use App\Models\University;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use App\Models\Sop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $this->addUsers();
            $this->addCategories();
            $this->addServices();
            $this->addBlogs();
            $this->addTestimonials();
            $this->addBanners();
            $this->addTeamMembers();
            $this->addClients();
            -$this->addSiteSettings();
            $this->addAboutCompany();
            $this->addFaqs();
            
        });
    }

    private function addCategories(): void
    {
        $cats = ['Study Abroad', 'Test Preparation', 'Visa Services', 'Career Counseling', 'Tours & Travel'];
        foreach ($cats as $c) {
            $cat = \App\Models\Category::create([
                'name' => $c,
                'slug' => Str::slug($c),
                'uuid' => Str::uuid(),
                'description' => "All about $c in Nepal.",
            ]);
        }
    }

    private function addUsers(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
    private function addServices(): void
    {
        $services = [
            'IELTS Preparation',
            'TOEFL Preparation',
            'PTE Coaching',
            'Student Visa',
            'Tourist Visa',
            'Work Visa',
            'Career Counseling',
            'Air-ticketing',
        ];
        foreach ($services as $s) {
            $ser = \App\Models\Service::create([
                'name'        => $s,
                'slug'        => Str::slug($s),
                'uuid'        => Str::uuid(),
                'description' => "Professional $s services tailored for Nepali students.",
                'parent_id'   => null,
            ]);
        }
    }

    private function addBlogs(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $blog = \App\Models\Blog::create([
                'name'            => "Top 10 Tips for Studying Abroad #$i",
                'slug'             => "study-abroad-tips-$i",
                'uuid'             => Str::uuid(),
                'short_description' => "Essential tips for Nepali students planning to study abroad.",
                'description'      => fake()->realText(600),
                'category_id'      => rand(1, 5),
                'user_id'          => 1,
            ]);
        }
    }

    private function addTestimonials(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $t = \App\Models\Testimonial::create([
                'name'          => fake()->name(),
                'message'       => fake()->realText(120),
                'rating'        => rand(4, 5),
                'status'        => 1,
                'submitted_date' => now()->subDays(rand(1, 30)),
                'uuid'          => Str::uuid(),
            ]);
        }
    }

    private function addBanners(): void
    {
        $titles = ['Welcome to NepGen', 'Study Abroad Fair', 'IELTS Crash Course', 'Visa Success Stories'];
        foreach ($titles as $t) {
            $b = \App\Models\Banner::create([
                'name'       => $t,
                'uuid'        => Str::uuid(),
                'description' => fake()->realText(100),
                'type'        => 'home',
                'status'      => 1,
            ]);
        }
    }

    private function addTeamMembers(): void
    {
        $names = ['Aarav Shrestha', 'Sita Gurung', 'Binod Rai', 'Anjali Thapa', 'Prakash Lama'];
        foreach ($names as $n) {
            $m = \App\Models\TeamMember::create([
                'name'           => $n,
                'uuid'           => Str::uuid(),
                'position'       => ['Trainer', 'Expert', 'Consultant', 'Marketing Head'][rand(0, 3)],
                'bio'            => fake()->realText(120),
                'email'          => Str::slug($n) . '@nepgen.edu.np',
                // 'specialties'    => json_encode(['', 'Visa', 'Career Guidance']),
                'experience'     => rand(1, 5) . ' years',
                'status'         => 1,
            ]);
        }
    }

    private function addClients(): void
    {
        $clients = ['Kathmandu University', 'Tribhuvan University', 'British Council', 'IDP Nepal', 'Qatar Airways'];
        foreach ($clients as $c) {
            \App\Models\Client::create([
                'name'        => $c,
                'uuid'        => Str::uuid(),
                'website'     => 'https://' . Str::slug($c) . '.com',
                'status'      => 1,
            ]);
        }
    }

    private function addSiteSettings(): void
    {
        \App\Models\SiteSetting::create([
            'company_name' => 'NepGen',
            'uuid'         => Str::uuid(),
            'email'        => 'info@nepgen.com',
            'phone'        => '+977-1-4423456',
            'location'     => 'Putalisadak, Kathmandu, Nepal',
            'map'          => '<iframe src="..."></iframe>',
            'social_links' => json_encode([
                'facebook'  => 'https://facebook.com/nepgen',
                'instagram' => 'https://instagram.com/nepgen',
                'twitter'   => 'https://twitter.com/nepgen',
            ]),
        ]);
    }

    private function addAboutCompany(): void
    {
        \App\Models\AboutCompany::create([
            'name'       => 'About NepGen',
            'uuid'        => Str::uuid(),
            'description' => 'Established in 2008, NepGen has been a pioneer in Nepal.',
            'vision'      => 'To be the most trusted bridge between Nepali students and world-class education.',
            'mission'     => 'Provide honest, affordable and result-oriented services.',
            'objective'   => 'To be the most trusted bridge between Nepali students and world-class education.',
        ]);
    }

    private function addFaqs(): void
    {
        $faqs = [
            ['question' => 'What is NepGen?', 'answer' => 'NepGen is a pioneer in Nepal.'],
            ['question' => 'What is the mission of NepGen?', 'answer' => 'Provide honest, affordable and result-oriented services.'],
            ['question' => 'What is the vision of NepGen?', 'answer' => 'To be the most trusted bridge between Nepali students and world-class education.'],
        ];
        foreach ($faqs as $f) {
            \App\Models\Faq::create($f + ['uuid' => Str::uuid()]);
        }
    }
}
