<?php

namespace App\Http\Requests;

use App\Models\Service;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreServiceRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('service_create');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
            'slug' => [
                'string',
                'required',
                'unique:services',
            ],
            'gallary' => [
                'array',
            ],
            'meta_title' => [
                'string',
                'nullable',
            ],
            'sort_description' => [
                'required',
            ],
        ];
    }
}
