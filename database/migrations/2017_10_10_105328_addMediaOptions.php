<?php

use Illuminate\Database\Migrations\Migration;
use Dot\Options\Facades\Option;

/**
 * Class AddMediaOptions
 */
class AddMediaOptions extends Migration
{

    /**
     * Media options
     * @var array
     */
    protected $options = [
        'media_allowed_file_types' => "jpg,png,jpeg,bmp,gif,zip,doc,docx,rar,zip,pdf,txt,csv,xls",
        'media_max_file_size' => 512000,
        'media_max_width' => 2500,
        'media_thumbnails' => 0,
        'media_resize_mode' => 'resize',
        'media_resize_background_color' => '#ffffff',
        'media_resize_gradient_first_color' => '#ffffff',
        'media_resize_gradient_second_color' => '#000000'
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach ($this->options as $name => $value) {
            Option::set($name, $value);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach ($this->options as $name => $value) {
            Option::delete($name);
        }
    }
}
