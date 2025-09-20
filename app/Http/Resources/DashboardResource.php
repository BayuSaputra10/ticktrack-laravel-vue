<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total_tickets' => data_get($this, 'total_tickets'),
            'active_tickets' => data_get($this, 'active_tickets'),
            'resolved_tickets' => data_get($this, 'resolved_tickets'),
            'avg_resolution_time' => data_get($this, 'avg_resolution_time'),
            'status_distribution' => [
                'open' => data_get($this, 'status_distribution.open', 0),
                'onprogress' => data_get($this, 'status_distribution.onprogress', 0),
                'resolved' => data_get($this, 'status_distribution.resolved', 0),
                'rejected' => data_get($this, 'status_distribution.rejected', 0),
            ],
        ];
    }
}
