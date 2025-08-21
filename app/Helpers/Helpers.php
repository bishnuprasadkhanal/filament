<?php

use App\Models\Banner;

function getRandomImage()
{
    return 'https://picsum.photos/200/300?random=' . rand(1, 1000);
}

function getBanner($type = 'home')
{

    $query = Banner::whereStatus(true)->where('type', $type);
    if ($query->count() == 0) {
        return null;
    }
    if ($query->count() > 1) {
        return $query->get()->map(function ($banner) {
            return [
                'name' => $banner->name,
                'description' => $banner->description,
                'image' => $banner->getFirstMediaUrl('images') ?: null,
            ];
        });
    }
    $banner = $query->first();
    return [
        'name' => $banner->name,
        'description' => $banner->description,
        'image' => $banner->getFirstMediaUrl('images') ?: null,
    ];
}
