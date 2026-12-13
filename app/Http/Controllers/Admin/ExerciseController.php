<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExerciseController extends Controller
{
    public function index(Request $request)
    {
        $query = Exercise::query()->orderBy('muscle_group')->orderBy('name');
        if ($request->muscle_group) {
            $query->where('muscle_group', $request->muscle_group);
        }
        if ($request->q) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        return view('admin.exercises.index', ['exercises' => $query->paginate(18)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.exercises.form', ['exercise' => new Exercise(['difficulty' => 'beginner'])]);
    }

    public function store(Request $request)
    {
        $exercise = Exercise::create($this->validated($request, null));

        return redirect()->route('admin.exercises.show', $exercise)->with('success', 'تم إضافة التمرين');
    }

    public function show(Exercise $exercise)
    {
        return view('admin.exercises.show', compact('exercise'));
    }

    public function edit(Exercise $exercise)
    {
        return view('admin.exercises.form', compact('exercise'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $exercise->update($this->validated($request, $exercise));

        return redirect()->route('admin.exercises.show', $exercise)->with('success', 'تم تحديث التمرين');
    }

    public function destroy(Exercise $exercise)
    {
        $this->deleteFile($exercise);
        $exercise->delete();

        return redirect()->route('admin.exercises.index')->with('success', 'تم حذف التمرين');
    }

    private function validated(Request $request, ?Exercise $exercise): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'muscle_group' => ['required', Rule::in(array_keys(config('gym.muscle_groups')))],
            'equipment' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['required', Rule::in(array_keys(config('gym.difficulty')))],
            'video_url' => ['nullable', 'url', 'max:500'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/ogg', 'max:102400'], // حتى 100 ميجا
            'remove_video' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
            'steps' => ['nullable', 'string'],
            'tips' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('video')) {
            if ($exercise) {
                $this->deleteFile($exercise);
            }
            $file = $request->file('video');
            $name = uniqid('ex_', true).'.'.($file->guessExtension() ?: 'mp4');
            $file->move(public_path('uploads/videos'), $name);
            $data['video_file'] = 'uploads/videos/'.$name;
        } elseif ($exercise && $request->boolean('remove_video')) {
            $this->deleteFile($exercise);
            $data['video_file'] = null;
        }
        unset($data['video'], $data['remove_video']);

        return $data;
    }

    private function deleteFile(Exercise $exercise): void
    {
        if ($exercise->video_file && is_file(public_path($exercise->video_file))) {
            @unlink(public_path($exercise->video_file));
        }
    }
}
