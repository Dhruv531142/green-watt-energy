<?php

namespace App\Http\Requests;

use App\Models\Service;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateServiceRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('service_edit');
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
                'unique:services,slug,' . request()->route('service')->id,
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
