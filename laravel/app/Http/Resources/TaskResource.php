<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description ?? '...',
            'status' => $this->status,
            'created_at' => $this->when(
                $this->created_at !== null, 
                fn() => $this->created_at->format('d.m.Y H:i')
            ),
            'updated_at' => $this->when(
                $this->updated_at !== null, 
                fn() => $this->updated_at->format('d.m.Y H:i')
            ),
        ];
    }
}
