<?php

namespace App\Services;

use App\Http\Resources\BlogResource;
use App\Http\Resources\GalleryResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\PublicationResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\SiteSettingResource;
use App\Mail\ContactFormSubmitted;
use App\Models\AboutCompany;
use App\Models\Appointment;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Client;
use App\Models\ContactUs;
use App\Models\Country;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\UsefulLink;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\AboutCompanyResource;

class FrontService
{
    use ResponseTrait;
    protected int $limit;
    protected int $page;
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->limit = (int) $this->request->query('limit', 10);
        $this->page = (int) $this->request->query('page', 1);
    }


    public function getBanner(): array
    {
        $type = $this->request->query('type');

        if ($type) {
            return [
                'status' => 'ok',
                'method' => $this->request->method(),
                'data' => getBanner($type),
            ];
        }

        return $this->fetch(Banner::class);
    }

    public function getAbout(): array
    {
        return $this->fetchSingle(AboutCompany::class, AboutCompanyResource::class);
    }

    public function getCategories(): array
    {
        return $this->fetch(Category::class);
    }

    public function getBlogs(): array
    {
        return $this->fetch(Blog::class);
    }

    public function getBlogDetail(string $slug): array
    {
        return $this->fetchBySlug(Blog::class, $slug, BlogResource::class);
    }

    public function getClients(): array
    {
        return $this->fetch(Client::class);
    }

    public function getServices(): array
    {
        return $this->fetch(Service::class);
    }

    public function serviceDetail(string $slug): array
    {
        return $this->fetchBySlug(Service::class, $slug, ServiceResource::class);
    }

    public function getTeam(): array
    {
        return $this->fetch(TeamMember::class);
    }

    public function getTestimonials(): array
    {
        return $this->fetch(Testimonial::class);
    }

    public function getFaqs(): array
    {
        return $this->fetch(Faq::class);
    }

    public function siteSettings(): array
    {
        return $this->successResponse(new SiteSettingResource(SiteSetting::first()));
    }

    public function storeContact($data)
    {
        $contact = ContactUs::where('email', $data['email'])->first();
        if ($contact) {
            return [
                'status' => false,
                'message' => 'You have already sent a message!',
            ];
        }
        try {
            return DB::transaction(function () use ($data) {
                $contact = ContactUs::create($data);
                Mail::to($contact->email)
                    ->queue(new ContactFormSubmitted($contact));
                return [
                    'status' => true,
                    'message' => 'Thank you for your message! We will get back to you soon.',
                ];
            });
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function storeNewsletter($data)
    {
        $newsletter = Subscriber::where('email', $data['email'])->first();
        if ($newsletter) {
            return [
                'status' => false,
                'message' => 'You have already subscribed to our newsletter!',
            ];
        }
        try {
            return DB::transaction(function () use ($data) {
                Subscriber::create($data);
                return [
                    'status' => true,
                    'message' => 'Thank you for your subscription!',
                ];
            });
        } catch (\Throwable $th) {
            return [
                'status' => false,
                'message' => $th->getMessage(),
            ];
        }
    }
}
