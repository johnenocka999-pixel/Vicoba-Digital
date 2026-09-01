<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'contribution_minimum' => $this->contribution_minimum,
            'interest_rate' => $this->interest_rate,
            'status' => $this->status,
            'members_count' => $this->whenCounted('groupMembers'),
            'created_at' => $this->created_at,
        ];
    }
}
