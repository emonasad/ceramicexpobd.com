<?php

namespace App\Http\Requests;

use App\Models\ChildCategory;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyChildCategoryRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('child_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:child_categories,id',
        ];
    }
}
