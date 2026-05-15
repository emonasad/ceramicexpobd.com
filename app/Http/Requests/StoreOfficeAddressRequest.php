<?php

namespace App\Http\Requests;

use App\Models\OfficeAddress;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreOfficeAddressRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('office_address_create');
    }

    public function rules()
    {
        return [
            'office_name' => [
                'string',
                'required',
            ],
            'address' => [
                'required',
            ],
        ];
    }
}
