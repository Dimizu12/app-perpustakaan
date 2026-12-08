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
            'loan_date' => $this->loan_date?->toDateString(),
            'return_date' => $this->return_date?->toDateString(),
            'date_returned' => $this->date_returned?->toDateString(),
            'status' => $this->status,
            'fine_amount' => (float) $this->fine_amount,
            'fine_paid' => (bool) $this->fine_paid,
            'is_overdue' => $this->is_overdue,
            'books' => $this->loanItems->map(fn ($item) => [
                'id' => $item->book?->id,
                'title' => $item->book?->title,
            ]),
        ];
    }
}
