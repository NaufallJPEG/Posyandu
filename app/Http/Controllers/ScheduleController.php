<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::orderByDesc('date')->orderBy('time')->paginate(10);
        return view('schedules.index', compact('schedules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
        $schedule = Schedule::create($data);
        ActivityLog::record('created', 'Schedule', $schedule->id, null, $schedule->toArray(), null, 'Menambah jadwal: ' . $schedule->title);
        return back()->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $old = $schedule->toArray();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
        $schedule->update($data);
        ActivityLog::record('updated', 'Schedule', $schedule->id, $old, $schedule->fresh()->toArray(), null, 'Memperbarui jadwal: ' . $schedule->title);
        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $old = $schedule->toArray();
        $title = $schedule->title;
        $schedule->delete();
        ActivityLog::record('deleted', 'Schedule', $old['id'], $old, null, null, 'Menghapus jadwal: ' . $title);
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
