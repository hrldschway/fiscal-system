<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

trait Attachable 
{
    public function attach(Request $request, $model, $relatedModelName, $attachMode = 'multiple')
    {
        $relationship = lcfirst(Str::plural($relatedModelName));
        
        $relatedModelName = strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($relatedModelName)));

        $validatedData = Validator::make($request->all(), [
            $relatedModelName => [
                'bail',
                'required',
                'exists:' . Str::snake($relationship) . ',id',
                ($request->isMethod('post')) ? function ($attribute, $value, $fail) use ($model, $relationship) {
                    if ($model->$relationship->contains($value)) {
                        $fail(ucfirst(str_replace('_', ' ', $attribute)) . ' is already attached. Select another.');
                    }
                } : null,
            ],
        ])->validate();

        // dd($request->all());

        if($attachMode == 'multiple') {
            $model->$relationship()->attach($validatedData["{$relatedModelName}"]);
        } else {
            $model->$relationship()->sync($validatedData["{$relatedModelName}"]);   
        }
    }

    public function detach($model, $relatedModel)
    {
        $relationship = lcfirst(Str::plural(class_basename($relatedModel)));

        $model->$relationship()->detach($relatedModel);
    }
}