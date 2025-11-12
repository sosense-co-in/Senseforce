<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // return [
        //     "id" => $this->id,
        //     "subject" => $this->subject,
        //     "account" => $this->account,
        //     "contact" => $this->contact,
        //     'assignee' => $this->assignee,
        //     'owner' => $this->owner['first_name'] . " " . $this->owner['last_name'],

        // ];
        return parent::toArray($request);
    }
}
