<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::orderBy('sort_order')->orderBy('name')->withCount('bookings')->withAvg('reviews', 'rating')->get();

        return view('admin.tutors.index', compact('tutors'));
    }

    public function create()
    {
        return view('admin.tutors.form', ['tutor' => new Tutor(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Tutor::create($this->validated($request));

        return redirect()->route('admin.tutors.index')->with('status', 'Tutor added.');
    }

    public function edit(Tutor $tutor)
    {
        return view('admin.tutors.form', compact('tutor'));
    }

    public function update(Request $request, Tutor $tutor)
    {
        $tutor->update($this->validated($request));

        return redirect()->route('admin.tutors.index')->with('status', "{$tutor->name} updated.");
    }

    public function destroy(Tutor $tutor)
    {
        $tutor->delete();

        return redirect()->route('admin.tutors.index')->with('status', 'Tutor removed.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'credentials' => ['nullable', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'years_experience' => ['nullable', 'integer', 'between:0,60'],
            'specialties' => ['nullable', 'string', 'max:255'],
            'photo_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'between:0,999'],
        ]);

        return array_merge($data, [
            'sort_order' => $data['sort_order'] ?? 0,
            'license_verified' => $request->boolean('license_verified'),
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
