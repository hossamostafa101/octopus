<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => ['required','string','max:255'],
            'code'     => ['required','string','max:50','unique:branches,code'],
            // 'city'     => ['required','in:makkah,madinah,jeddah,taif,riyadh'],
            'address'  => ['nullable','string','max:500'],
            'phone'    => ['nullable','string','max:50'],
            'email'    => ['nullable','email','max:255'],
            'user_id' => ['required','exists:users,id'],
            // 'is_active'=> ['nullable','boolean'],
            'notes'    => ['nullable','string'],
        ];
    }
}
