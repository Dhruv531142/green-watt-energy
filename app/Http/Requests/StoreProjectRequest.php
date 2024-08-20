<?php

namespace App\Http\Requests;

use App\Models\Project;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreProjectRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('project_create');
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
                'unique:projects',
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
