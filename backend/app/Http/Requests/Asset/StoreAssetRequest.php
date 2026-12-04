<?php

namespace App\Http\Requests\Asset;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Data utama aset
            'asset_name' => [
                'required',
                'string',
                'max:200',
            ],

            'purchase_date' => [
                'nullable',
                'date',
            ],

            'acquisition_cost' => [
                'required',
                'numeric',
                'min:0',
            ],

            'condition_status' => [
                'required',
                Rule::in([
                    'good',
                    'fair',
                    'poor',
                    'damaged',
                    'lost',
                ]),
            ],

            // Data tambahan (opsional)
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'brand' => [
                'nullable',
                'string',
                'max:100',
            ],

            'model' => [
                'nullable',
                'string',
                'max:100',
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'location_id' => [
                'nullable',
                'integer',
                'exists:locations,id',
            ],

            'assigned_user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where(function ($query) {
                        if ($this->filled('location_id')) {
                            $query->where(
                                'location_id',
                                $this->input('location_id')
                            );
                        }
                    }),
            ],

            'purchase_proof_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            // Relasi pengajuan aset (opsional)
            'asset_request_id' => [
                'nullable',
                'integer',
                'exists:asset_requests,id',
            ],

            'request_item_id' => [
                'nullable',
                'integer',
                'exists:asset_request_items,id',
            ],

            // Bukti pembelian (opsional)
            'purchase_proof' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],

            // Foto aset (opsional)
            'photo_asset' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'photo_sticker' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'photo_location' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'photo_memo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'memo_number' => ['nullable', 'string', 'max:100'],
        ];
    }
}
