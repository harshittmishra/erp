<?php

namespace App\location;

use Arbor\http\Respond;
use Arbor\http\Response;
use Arbor\view\View;

class LocationController
{
    public function __invoke(): Response
    {
        return Respond::html(View::render('location://views/location'));
    }

    public function create(): Response
    {
        return Respond::html(View::render('location://views/create-location'));
    }
}
