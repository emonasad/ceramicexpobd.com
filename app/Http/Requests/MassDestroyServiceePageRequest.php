<?php

namespace App\Http\Requests;

use App\Models\ServiceePage;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyServiceePageRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('servicee_page_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:servicee_pages,id',
        ];
    }
}
