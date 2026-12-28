<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePressInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'organization' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'request_type' => [
                'required',
                'string',
                Rule::in(['تصريح صحفي', 'مقابلة إعلامية', 'تغطية ميدانية', 'مواد عالية الدقة']),
            ],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'يرجى إدخال الاسم الكامل.',
            'organization.required' => 'يرجى إدخال اسم المؤسسة الإعلامية أو الجهة.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'request_type.in' => 'نوع الطلب المحدد غير معتمد.',
            'message.required' => 'يرجى كتابة تفاصيل الطلب الإعلامي.',
            'message.min' => 'يرجى كتابة تفاصيل واضحة للطلب (10 أحرف على الأقل).',
        ];
    }
}
