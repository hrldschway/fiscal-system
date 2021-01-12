<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AttachableForm extends Component
{
    public $items;

    public $model;

    public $relatedModelName;

    public $attachMode;

    public $routeName;

    public $routeParameters;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($items, $model, $relatedModelName, $routeName, $routeParameters, $attachMode = 'multiple')
    {
        $this->items = $items;
        $this->model = $model;
        $this->relatedModelName = $relatedModelName;
        $this->routeName = $routeName;
        $this->routeParameters = $routeParameters;
        $this->attachMode = $attachMode;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.attachable-form');
    }
}
