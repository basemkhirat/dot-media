<?php

namespace Dot\Media;

use Aws\Laravel\AwsFacade;
use Aws\Laravel\AwsServiceProvider;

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
