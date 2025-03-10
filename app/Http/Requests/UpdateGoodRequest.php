<?php

namespace App\Http\Requests;

use App\Services\DataService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|max:255|min:3',
            'url' => 'nullable|string',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|max:100000|min:1',
            'stock' => 'nullable|boolean',
            'sale_price' => 'nullable|numeric',
            'sale_percent' => 'nullable|numeric',
            'sale_coupon' => 'nullable|numeric',
            'count' => 'nullable|integer',
            'seo_title' => 'required|string',
            'seo_description' => 'required|string',
            'seo_keywords' => 'required|string',

        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('title'))
            $this->merge([
                'title' => trim($this->title),
                'url' => DataService::setUrlStatic($this->title)
            ]);
        if (!$this->has('stock'))
            $this->merge([
                'stock' => 0,
            ]);
    }
}
