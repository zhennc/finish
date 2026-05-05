<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public $message;
    public $status;
    public $resource;

    public function __construct($message, $status, $resource) {
        parent::__construct($resource);
        $this->status = $status;
        $this->message = $message;
    }

    public function toArray(Request $request): array
    {

        return [
            'status' => $this->status,
            'message' => $this->message,
            'Data' => $this->resource,
        ];
    }
}
