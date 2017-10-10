<?php

namespace Dot\Media;

use Aws\Laravel\AwsFacade;
use Aws\Laravel\AwsServiceProvider;
use Dot\Options\Facades\Option;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageServiceProvider;

class Media extends \Dot\Platform\Plugin
{

    protected $providers = [
        ImageServiceProvider::class,
        AwsServiceProvider::class,
    ];

    protected $aliases = [
        'Image' => Image::class,
        'AWS' => AwsFacade::class,
    ];

    function boot()
    {

        parent::boot();

        Option::page("media", function ($option) {
            $option->title(trans("media::options.media_options"))
                ->icon("fa-camera")
                ->order(1)
                ->view("media::options");
        });

        $media_path = config("media.drivers.local.path");

        if (!$media_path) {
            $media_path = public_path("uploads");
        }

        define("UPLOADS_PATH", $media_path);
        define("AMAZON", 1);
        define("AMAZON_URL", "https://" . config("media.s3.bucket") . ".s3-" . config("media.s3.region") . ".amazonaws.com/");

        require_once $this->getPath("helpers.php");
    }
    
}
