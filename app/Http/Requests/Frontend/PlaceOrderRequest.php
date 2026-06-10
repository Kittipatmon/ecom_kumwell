<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'กรุณาเลือกสินค้าอย่างน้อย 1 ชิ้น',
            'items.*.product_id.exists' => 'ไม่พบข้อมูลสินค้าชิ้นนี้ในระบบ',
            'items.*.quantity.min' => 'จำนวนสินค้าต้องไม่น้อยกว่า 1 ชิ้น',
        ];
    }
}
