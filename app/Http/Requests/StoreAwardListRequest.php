<?php

namespace App\Http\Requests;

use App\Models\AwardList;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAwardListRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('award_list_create');
    }

    public function rules()
    {
        return [
            'title' => [
                'string',
                'required',
            ],
        ];
    }
}
