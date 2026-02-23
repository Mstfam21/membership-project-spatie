<?php

namespace App\Http\Resources\Organization;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganiztaionResource extends JsonResource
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
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'parent' => new OrganizationResource($this->whenLoaded('parent')),
            'created_at' => $this->created_at->format("Y/m/d H:i:s"),
            'updated_at' => $this->updated_at->format("Y/m/d H:i:s")
        ];
    }
}
