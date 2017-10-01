<?php

namespace Dot\Media;

use Aws\Laravel\AwsFacade;
use Aws\Laravel\AwsServiceProvider;
use Config;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageServiceProvider;

class Plugin extends \Dot\Platform\Plugin
{

    public $providers = [
        ImageServiceProvider::class,
        AwsServiceProvider::class,
    ];

    public $aliases = [
        'Image' => Image::class,
        'AWS' => AwsFacade::class,
    ];

    /*
    public $permissions = [
        "manage_captions",
        "watermarking",
        "cropping"
    ];
    */

    /**
     * @return array
     */
    function info()
    {

        return [
            "name" => "media",
            "version" => "1.0",
        ];

    }

    function boot()
    {

        $media_path = config("media.drivers.local.path");

        if (!$media_path) {
            $media_path = public_path("uploads");
        }

        define("UPLOADS_PATH", $media_path);

        define("AMAZON", 1);
        define("AMAZON_URL", "https://" . Config::get("media.s3.bucket") . ".s3-" . config("media.s3.region") . ".amazonaws.com/");

        include __DIR__ . "/helpers.php";
        include __DIR__ . "/routes.php";

    }

}
