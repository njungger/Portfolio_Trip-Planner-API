<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->trips()->withCount('activities');
        if($request->filled('search')){
            $query->where('title','like','%'.$request->search.'%');
        }
        if($request->filled('is_public')){
            $query->where('is_public',$request->is_public);
        }
        if($request->filled('status')){
            $query->where('status',$request->status);
        }
        return response()->json($query->latest('id')->paginate(10),200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=>['string','required','max:120',Rule::unique('trips')->where('user_id',$request->user()->id)],
            'destination'=>'string|required|max:100',
            'start_date'=>'date|required',
            'end_date'=>'date|after_or_equal:start_date',
            'budget'=>'integer',
            'is_public'=>'boolean'
        ]);
        $trip = $request->user()->trips()->create($validated);
        return response()->json($trip,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip)
    {
        $this->authorize('view',$trip);
        $trip->load(['user:id,name','activities'=>fn($q)=>$q->orderBy('date','desc')->orderBy('id','desc')]);
        $trip->total_cost = $trip->activities()->sum('cost');
        $trip->remaining = $trip->budget-$trip->total_cost;
        return response()->json($trip,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        $this->authorize('update',$trip);
        abort_if($trip->status === 'confirmed',422,'Trip telah dikonfirmasi!');
        $validated = $request->validate([
            'title'=>['sometimes','string','required','max:120',Rule::unique('trips')->where('user_id',$request->user()->id)],
            'destination'=>'sometimes|string|required|max:100',
            'start_date'=>'sometimes|date|required',
            'end_date'=>'sometimes|date|after_or_equal:start_date',
            'budget'=>'sometimes|integer',
            'is_public'=>'sometimes|boolean'
        ]);
        $trip->update($validated);
        return response()->json($trip->fresh(),200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip)
    {
        $this->authorize('delete',$trip);
        abort_if($trip->status === 'confirmed',422,'Trip telah dikonfirmasi!');
        $trip->delete();
        return response()->json(null,204);
    }

    public function publicIndex(Request $request)
    {
        $query = Trip::query()->where('is_public',1);
        if($request->filled('search')){
            $query->where('title','like','%'.$request->search.'%');
        }
        return response()->json($query->latest()->paginate(10),200);
    }
    public function confirm(Trip $trip)
    {
        $this->authorize('update',$trip);
        abort_if(! $trip->activities()->exists(),422,'Trip belum ada activity!');
        abort_if($trip->status === 'confirmed',422,'Trip telah dikonfirmasi!');
        $trip->update(['status'=>'confirmed']);
        return response()->json($trip->fresh(),200);
    }
    public function duplicate(Request $request,Trip $trip)
    {
        $this->authorize('view',$trip);
        $title = $trip->title.'[salinan]';
        abort_if($request->user()->trips()->where('title',$title)->exists(),409,'Anda telah memiliki trip serupa!');
        $copy = DB::transaction(function () use($trip,$title,$request){
            $copy = $request->user()->trips()->create([
                'title'=>$title,
                'destination'=>$trip->destination,
                'start_date'=>$trip->start_date,
                'end_date'=>$trip->end_date,
                'budget'=>$trip->budget,
                'is_public'=>0
            ]);
            foreach($trip->activities as $activity){
                $copy->activities()->create($activity->only(['name','category','cost','date']));
            }
            return $copy;
        });
        return response()->json($copy->fresh()->load('activities'),201);
    }
}
