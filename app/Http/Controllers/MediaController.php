<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Optix\Media\MediaUploader;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MediaController extends Controller
{
    public function show($route, $id)
    {
        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        return view('document.show', compact('route', 'id', 'model'));
    }

    public function attachMediaForm($route, $id)
    {
        return view('document.attach', compact('route', 'id'));
    }

    public function attachMediaStore(Request $request, $route, $id)
    {
        Validator::make($request->all(), [
            'image' => ['bail', 'required', 'image']
        ])->validate();

        $file = $request->file('image');

        $media = MediaUploader::fromFile($file)->upload();

        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        $model->attachMedia($media, 'images');

        $model->attachMedia($media, 'thumbnails');

        return redirect()->route('medias.show', compact('route', 'id'))->withStatus("Document was attached to {$modelName}!");
    }

    public function detachMedia($route, $id, $document)
    {
        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        $model->detachMedia($document);

        return redirect()->back()->withStatus("Document was detached to {$modelName}!");
    }
    
    public function attachProfilePhotoForm($route, $id)
    {
        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        $profilePhoto = $model->profilePhoto()->first();

        return view('document.attach-profile-photo', compact('route', 'id', 'profilePhoto'));
    }

    public function attachProfilePhotoStore(Request $request, $route, $id)
    {
        Validator::make($request->all(), [
            'image' => ['bail', 'required', 'image']
        ])->validate();

        $file = $request->file('image');
        
        $media = MediaUploader::fromFile($file)->upload();

        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);
        
        $profilePhoto = $model->profilePhoto()->first();

        if($profilePhoto) {
            $model->detachMedia($profilePhoto);
        }

        $model->attachMedia($media, 'profile-photo');

        $model->attachMedia($media, 'thumbnails');

        if(Route::has(Str::plural($route) . '.show')) {
            return redirect()->route(Str::plural($route) . '.show', $id)->withStatus("The profile photo was attached to {$modelName}!");
        } else {
            return redirect()->route('dashboard')->withStatus("The profile photo was attached to {$modelName}!");
        }
    }
}
