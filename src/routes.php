<?php

/*
 * WEB
 */

Route::group(array(
    "prefix" => ADMIN,
    "middleware" => ["web", "auth"],
        ), function($route) {
        $route->group(array("prefix" => "media"), function($route) {
        $route->any('/get/{offset?}/{type?}/{q?}', array("as" => "admin.media.index", "uses" => "Dot\Media\Controllers\MediaController@index"));
        $route->any('/save_gallery', array("as" => "admin.media.save_gallery", "uses" => "Dot\Media\Controllers\MediaController@save_gallery"));
        $route->any('/save', array("as" => "admin.media.save", "uses" => "Dot\Media\Controllers\MediaController@save"));
        $route->any('/delete', array("as" => "admin.media.delete", "uses" => "Dot\Media\Controllers\MediaController@delete"));
        $route->any('/upload', array("as" => "admin.media.upload", "uses" => "Dot\Media\Controllers\MediaController@upload"));
        $route->any('/download', array("as" => "admin.media.download", "uses" => "Dot\Media\Controllers\MediaController@download"));
        $route->any('/link', array("as" => "admin.media.link", "uses" => "Dot\Media\Controllers\MediaController@link"));
        $route->any('/crop', array("as" => "admin.media.crop", "uses" => "Dot\Media\Controllers\MediaController@crop"));
        $route->any('/watermark', array("as" => "admin.media.watermark", "uses" => "Dot\Media\Controllers\MediaController@watermark"));
        $route->any('/galleries/create', array("as" => "admin.media.gallery_create", "uses" => "Dot\Media\Controllers\MediaController@gallery_create"));
        $route->any('/galleries/delete', array("as" => "admin.media.gallery_delete", "uses" => "Dot\Media\Controllers\MediaController@gallery_delete"));
        $route->any('/galleries/edit', array("as" => "admin.media.gallery_edit", "uses" => "Dot\Media\Controllers\MediaController@gallery_edit"));
    });
});


/*
 * API
 */
Route::group([
    "prefix" => API,
    "middleware" => ["auth:api"]
], function ($route) {
        $route->get("/media/show", "MediaApiController@show");
        $route->post("/media/create", "MediaApiController@create");
        $route->post("/media/update", "MediaApiController@update");
        $route->post("/media/destroy", "MediaApiController@destroy");
});


