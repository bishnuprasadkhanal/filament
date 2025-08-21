<?php

namespace App\Enums;

enum BannerType: string
{
    case HOME = 'home';
    case ABOUT = 'about';
    case CONTACT = 'contact';
    case BLOG = 'blog';
    case SERVICE = 'service';
    case DESTINATION = 'destination';
}