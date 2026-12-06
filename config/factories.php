<?php
declare(strict_types=1);

use App\Controller\AuthController;
use App\Controller\CookiesConsentController;
use App\Controller\Dashboard\CampController;
use App\Controller\Dashboard\GalleryCategoryController;
use App\Controller\Dashboard\ContactController;
use App\Controller\Dashboard\FeesController;
use App\Controller\Dashboard\GalleryController;
use App\Controller\Dashboard\ImportantPostsController;
use App\Controller\Dashboard\LocationController;
use App\Controller\Dashboard\NewsController;
use App\Controller\Dashboard\HomepageController;
use App\Controller\Dashboard\OverviewController;
use App\Controller\Dashboard\SubscribersController;
use App\Controller\Dashboard\TimetableController;
use App\Controller\PublicCsrfController;
use App\Controller\PublicNewsController;
use App\Controller\PublicSubscribersController;
use App\Controller\SeoController;
use App\Controller\SiteController;
use App\Factories\ControllerFactories\AuthControllerFactory;
use App\Factories\ControllerFactories\CookiesConsentControllerFactory;
use App\Factories\ControllerFactories\Dashboard\CampControllerFactory;
use App\Factories\ControllerFactories\Dashboard\GalleryCategoryControllerFactory;
use App\Factories\ControllerFactories\Dashboard\ContactControllerFactory;
use App\Factories\ControllerFactories\Dashboard\FeesControllerFactory;
use App\Factories\ControllerFactories\Dashboard\GalleryControllerFactory;
use App\Factories\ControllerFactories\Dashboard\ImportantPostsControllerFactory;
use App\Factories\ControllerFactories\Dashboard\LocationControllerFactory;
use App\Factories\ControllerFactories\Dashboard\NewsControllerFactory;
use App\Factories\ControllerFactories\Dashboard\HomepageControllerFactory;
use App\Factories\ControllerFactories\Dashboard\OverviewControllerFactory;
use App\Factories\ControllerFactories\Dashboard\SubscribersControllerFactory;
use App\Factories\ControllerFactories\Dashboard\TimetableControllerFactory;
use App\Factories\ControllerFactories\PublicCsrfControllerFactory;
use App\Factories\ControllerFactories\PublicNewsControllerFactory;
use App\Factories\ControllerFactories\PublicSubscribersControllerFactory;
use App\Factories\ControllerFactories\SeoControllerFactory;
use App\Factories\ControllerFactories\SiteControllerFactory;


return [
    NewsController::class => NewsControllerFactory::class,
    ImportantPostsController::class => ImportantPostsControllerFactory::class,
    GalleryController::class => GalleryControllerFactory::class,
    TimetableController::class => TimetableControllerFactory::class,
    FeesController::class => FeesControllerFactory::class,
    CampController::class => CampControllerFactory::class,
    ContactController::class => ContactControllerFactory::class,
    HomepageController::class => HomepageControllerFactory::class,
    SubscribersController::class => SubscribersControllerFactory::class,
    OverviewController::class => OverviewControllerFactory::class,
    GalleryCategoryController::class => GalleryCategoryControllerFactory::class,
    LocationController::class => LocationControllerFactory::class,

    PublicSubscribersController::class => PublicSubscribersControllerFactory::class,
    PublicNewsController::class => PublicNewsControllerFactory::class,
    SeoController::class => SeoControllerFactory::class,
    SiteController::class => SiteControllerFactory::class,
    AuthController::class => AuthControllerFactory::class,
    CookiesConsentController::class => CookiesConsentControllerFactory::class,
    PublicCsrfController::class => PublicCsrfControllerFactory::class,
];
