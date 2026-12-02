<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Trip;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request,Trip $trip)
    {
        return response()->json($trip->activities()->orderBy('date','desc')->orderBy('id','desc')->paginate(10),200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trip $trip)
    {
        abort_if($trip->status === 'confirmed',422,'Trip yang telah dikonfirmasi tidak bisa diubah!');
        abort_if($trip->withCount('activities') >= 10,422,'Trip sudah terlalu banyak activity!');
        $validated = $request->validate([
            'name'=>'string|required|max:100',
            'category'=>'enum|in:transport,makan,penginapan,hiburan,lainnya',
            'cost'=>'integer',
            'date'=>['date','before_or_equal:'.$trip->end_date,'after_or_equal:'.$trip->start_date]
        ]);
        $activity = $trip->activities()->create($validated);
        return response()->json($activity,200);
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        abort_if($activity->trip->status === 'confirmed',422,'Trip yang telah dikonfirmasi tidak bisa diubah!');
        $this->authorize('update',$activity);
        $validated = $request->validate([
            'name'=>'sometimes|string|required|max:100',
            'category'=>'sometimes|enum|in:transport,makan,penginapan,hiburan,lainnya',
            'cost'=>'sometimes|integer',
            'date'=>['sometimes','date','before_or_equal:'.$activity->trip->end_date,'after_or_equal:'.$activity->trip->start_date]
        ]);
        $activity->update($validated);
        return response()->json($activity->fresh(),200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        $this->authorize('delete',$activity);
        abort_if($activity->trip->status === 'confirmed',422,'Trip yang telah dikonfirmasi tidak bisa diubah!');
        $activity->delete();
        return response()->json(null,204);
    }
}
