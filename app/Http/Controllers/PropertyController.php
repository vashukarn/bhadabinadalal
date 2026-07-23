<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function show(Property $property): View
    {
        $viewerIsOwner = auth()->check() && auth()->id() === $property->owner_id;
        $isVisible = $property->status === 'published' && !$property->isExpired();
        abort_unless($isVisible || $viewerIsOwner, 404);

        $property->loadMissing(['owner', 'photos', 'amenities']);
        if (!$viewerIsOwner) {
            DB::table('properties')->where('id', $property->id)->increment('view_count');
        }

        return view('properties.show', ['property' => $property]);
    }
}
