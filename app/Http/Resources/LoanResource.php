<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member' => [
                'id' => $this->member?->id,
                'name' => $this->member?->name,
            ],
            'officer' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'loan_date' => $this->loan_date,
            'return_date' => $this->return_date,
            'date_returned' => $this->date_returned,
            'status' => $this->status,
            'books' => $this->loanItems->map(fn ($item) => [
                'id' => $item->book?->id,
                'title' => $item->book?->title,
            ]),
        ];
    }
}
