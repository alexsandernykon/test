<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DomainResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->user->name,
            'domain' => $this->domain,
            'status' => $this->status,
            'last_checked_at' => Carbon::parse($this->last_checked_at)->format('Y-m-d H:i:s'),
        ];
    }
}
