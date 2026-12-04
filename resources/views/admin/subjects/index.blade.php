@extends('layouts.app', ['title' => 'Thapar LMS · Subjects'])

@section('content')
    <section class="shell">
        <div class="toolbar">
            <div>
                <span class="badge">Admin · Subjects</span>
                <h1>Subjects</h1>
                <p class="muted">Add subjects to a semester and optionally assign a teacher.</p>
            </div>
            <div class="actions-inline">
                <a class="btn small secondary" href="{{ route('admin.semesters.index') }}">Manage Semesters</a>
                <a class="btn small secondary" href="{{ route('admin.dashboard') }}">Back to Admin Dashboard</a>
            </div>
        </div>

        <div class="cards-2">
            <div class="panel surface-accent">
                <h2>Add subject</h2>
                <form method="POST" action="{{ route('admin.subjects.store') }}">
                    @csrf
                    <div class="field">
                        <label for="semester_id">Semester</label>
                        <select id="semester_id" name="semester_id" required>
                            <option value="">Select semester</option>
                            @foreach ($semesters as $semester)
                                <option value="{{ $semester->id }}" @selected((string) old('semester_id') === (string) $semester->id)>{{ $semester->name }} ({{ $semester->code }})</option>
                            @endforeach
                        </select>
                        @if ($semesters->isEmpty())
                            <p class="muted">Add a <a href="{{ route('admin.semesters.index') }}">semester</a> first.</p>
                        @endif
                    </div>
                    <div class="field">
                        <label for="staff_user_id">Assigned teacher <span class="muted">(optional)</span></label>
                        <select id="staff_user_id" name="staff_user_id">
                            <option value="">Assign later</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected((string) old('staff_user_id') === (string) $teacher->id)>{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cards-2">
                        <div class="field">
                            <label for="title">Subject title</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Database Systems" required>
                        </div>
                        <div class="field">
                            <label for="code">Subject code</label>
                            <input id="code" type="text" name="code" value="{{ old('code') }}" placeholder="CSE201" maxlength="20" required>
                        </div>
                    </div>
                    <div class="cards-2">
                        <div class="field">
                            <label for="credits">Credits</label>
                            <input id="credits" type="number" name="credits" value="{{ old('credits', 3) }}" min="1" max="20" required>
                        </div>
                        <div class="field">
                            <label><input type="checkbox" name="is_elective" value="1" @checked(old('is_elective'))> Elective subject</label>
                        </div>
                    </div>
                    <div class="field">
                        <button type="submit">Add Subject</button>
                    </div>
                </form>
            </div>

            <div class="panel">
                <h2>Available subjects</h2>
                <table>
                    <thead>
                        <tr><th>Code</th><th>Subject</th><th>Semester</th><th>Teacher</th><th>Credits</th><th>Type</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr>
                                <td><code>{{ $subject->code }}</code></td>
                                <td>{{ $subject->title }}</td>
                                <td>{{ $subject->semester->name }}</td>
                                <td>{{ $subject->teacher?->name ?? 'Unassigned' }}</td>
                                <td>{{ $subject->credits }}</td>
                                <td>{{ $subject->is_elective ? 'Elective' : 'Core' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6">No subjects have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
