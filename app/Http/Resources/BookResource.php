<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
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
            'isbn' => $this->isbn,
            'description' => $this->description,
            'available' => $this->available,
            'category' => $this->whenLoaded('category', fn () => CategoryResource::make($this->category)),
            'author' => $this->whenLoaded('author', fn () => AuthorResource::make($this->author)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
