<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $events = Event::query()->orderBy('starts_at')->orderBy('slug')->get();

        return EventResource::collection($events);
    }

    public function show(Event $event): EventResource
    {
        return new EventResource($event);
    }
}
