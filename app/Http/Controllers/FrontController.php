<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Http\Requests\ContactUsRequest;
use App\Http\Requests\NewsletterRequest;
use App\Services\FrontService;
use App\Traits\ResponseTrait;

class FrontController extends Controller
{
    use ResponseTrait;
    public function __construct(protected FrontService $frontService) {}

    public function banners()
    {
        try {
            $banner = $this->frontService->getBanner();
            return $this->showResponse($banner);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function about()
    {
        try {
            $about = $this->frontService->getAbout();
            return $this->showResponse($about);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function categories()
    {
        try {
            $categories = $this->frontService->getCategories();
            return $this->listResponse($categories);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function blogs()
    {
        try {
            $blogs = $this->frontService->getBlogs();
            return $this->listResponse($blogs);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function blogDetail($blog)
    {
        try {
            $blog = $this->frontService->getBlogDetail($blog);
            return $this->showResponse($blog);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function clients()
    {
        try {
            $clients = $this->frontService->getClients();
            return $this->listResponse($clients);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function services()
    {
        try {
            $services = $this->frontService->getServices();
            return $this->listResponse($services);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function serviceDetail($service)
    {
        try {
            $service = $this->frontService->serviceDetail($service);
            return $this->showResponse($service);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function countries()
    {
        try {
            $countries = $this->frontService->getCountries();
            return $this->listResponse($countries);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function publications()
    {
        try {
            $publications = $this->frontService->getPublications();
            return $this->listResponse($publications);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }
    public function publicationDetail($publication)
    {
        try {
            $publication = $this->frontService->getPublicationDetail($publication);
            return $this->showResponse($publication);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function projects()
    {
        try {
            $projects = $this->frontService->getProjects();
            return $this->listResponse($projects);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function projectDetail($project)
    {
        try {
            $project = $this->frontService->getProjectDetail($project);
            return $this->showResponse($project);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function galleries()
    {
        try {
            $galleries = $this->frontService->getGalleries();
            return $this->listResponse($galleries);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function galleryDetail($gallery)
    {
        try {
            $gallery = $this->frontService->getGalleryDetail($gallery);
            return $this->showResponse($gallery);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }
    public function team()
    {
        try {
            $team = $this->frontService->getTeam();
            return $this->listResponse($team);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function testimonials()
    {
        try {
            $testimonials = $this->frontService->getTestimonials();
            return $this->listResponse($testimonials);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function faqs()
    {
        try {
            $faqs = $this->frontService->getFaqs();
            return $this->listResponse($faqs);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function usefulLinks()
    {
        try {
            $usefulLinks = $this->frontService->getUsefulLinks();
            return $this->listResponse($usefulLinks);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function siteSettings()
    {
        try {
            $siteSettings = $this->frontService->siteSettings();
            return $this->showResponse($siteSettings);
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }


    public function appointment(AppointmentRequest $request)
    {
        try {
            $appointment = $this->frontService->storeAppointment($request->validated());
            if (!$appointment['status']) {
                $this->setMessage($appointment['message']);
                return $this->errorResponse($appointment['message'], 422);
            }
            $this->setMessage($appointment['message']);
            return $this->createdResponse();
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function contact(ContactUsRequest $request)
    {
        try {
            $contact = $this->frontService->storeContact($request->validated());
            if (!$contact['status']) {
                $this->setMessage($contact['message']);
                return $this->errorResponse($contact['message'], 422);
            }
            $this->setMessage($contact['message']);
            return $this->createdResponse();
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }

    public function newsletter(NewsletterRequest $request)
    {
        try {
            $newsletter = $this->frontService->storeNewsletter($request->validated());
            if (!$newsletter['status']) {
                $this->setMessage($newsletter['message']);
                return $this->errorResponse($newsletter['message'], 422);
            }
            $this->setMessage($newsletter['message']);
            return $this->createdResponse();
        } catch (\Throwable $th) {
            return $this->exceptionResponse($th);
        }
    }
}
