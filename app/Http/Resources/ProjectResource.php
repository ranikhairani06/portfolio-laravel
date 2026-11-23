<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'thumbnail' => $this->thumbnail
                ? asset('storage/'.$this->thumbnail)
                : null,
            'status' => $this->status,
            'project_date' => $this->project_date,
            'category' => $this->category?->name,
            'technologies' => $this->technologies->pluck('name'),
        ];
    }
}
