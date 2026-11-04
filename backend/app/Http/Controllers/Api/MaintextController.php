<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PhotoResource;
use App\Models\Photo;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MaintextController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PhotoResource::collection(Photo::latest()->take(3)->get());
    }
}
