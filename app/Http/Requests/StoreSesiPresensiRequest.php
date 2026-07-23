<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSesiPresensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isDosen() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        $dosenId = $this->user()->dosen?->id;

        return [
            'jadwal_id' => [
                'required',
                Rule::exists('jadwal', 'id')->where(function ($query) use ($dosenId) {
                    if ($dosenId) {
                        $query->where('dosen_id', $dosenId);
                    }
                    $query->where('status', true);
                }),
            ],
            'pertemuan_ke' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'opened_at' => 'required|date',
            'expired_at' => 'required|date|after:opened_at',
        ];
    }
}
