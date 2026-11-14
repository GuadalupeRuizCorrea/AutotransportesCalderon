<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ContratoCollection extends ResourceCollection
{
    public $collects = ContratoResource::class;
}