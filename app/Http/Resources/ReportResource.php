<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ReportResource extends JsonResource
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
            // Gunakan whenLoaded untuk relasi with('user') ada di controller 
            'user' => new UserResource($this->whenLoaded('user')),
            'category' => CategoryResource::make($this->category),
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'image' => $this->image ? Storage::url($this->image) : null,    
            'status' => $this->status        
        ];
    }
}
