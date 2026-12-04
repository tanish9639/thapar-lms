@extends('layouts.app', ['title' => 'Thapar LMS · Semesters'])

@section('content')
    <section class="shell">
        <div class="toolbar">
            <div>
                <span class="badge">Admin · Semesters</span>
                <h1>Semesters</h1>
                <p class="muted">Add academic semesters before assigning students or subjects to them.</p>
            </div>
            <a class="btn small secondary" href="{{ route('admin.dashboard') }}">Back to Admin Dashboard</a>
        </div>

        <div class="cards-2">
            <div class="panel surface-accent">
                <h2>Add semester</h2>
                <form method="POST" action="{{ route('admin.semesters.store') }}">
                    @csrf
                    <div class="field">
                        <label for="name">Semester name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Semester 3" required>
                    </div>
                    <div class="field">
                        <label for="code">Semester code</label>
                        <input id="code" type="text" name="code" value="{{ old('code') }}" placeholder="SEM3" maxlength="20" required>
                    </div>
                    <div class="cards-2">
                        <div class="field">
                            <label for="start_date">Start date</label>
                            <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" required>
                        </div>
                        <div class="field">
                            <label for="end_date">End date</label>
                            <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" required>
                        </div>
                    </div>
                    <div class="field">
                        <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active'))> Make this the active semester</label>
                    </div>
                    <div class="field">
                        <button type="submit">Add Semester</button>
                    </div>
                </form>
            </div>

            <div class="panel">
                <h2>Available semesters</h2>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Code</th><th>Dates</th><th>Subjects</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($semesters as $semester)
                            <tr>
                                <td>{{ $semester->name }}</td>
                                <td><code>{{ $semester->code }}</code></td>
                                <td>{{ $semester->start_date->format('d M Y') }} – {{ $semester->end_date->format('d M Y') }}</td>
                                <td>{{ $semester->subjects_count }}</td>
                                <td>{{ $semester->is_active ? 'Active' : 'Inactive' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No semesters have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
