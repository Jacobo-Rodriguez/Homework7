<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{

    public function create(Request $request)
    {
        $subject_id = $request->subject_id;
        return view('activities.create', compact('subject_id'));
    }

    public function store(Request $request)
    {
        Activity::create($request->all());
        return redirect()->route('subjects.show',$request->subject_id);
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $activity->update($request->all());
        return redirect()->route('subjects.show',$activity->subject_id);
    }

    public function destroy(Activity $activity)
    {
        $subject = $activity->subject_id;
        $activity->delete();

        return redirect()->route('subjects.show',$subject);
    }
}