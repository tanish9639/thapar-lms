@extends('layouts.app', ['title' => 'Thapar LMS · Departments'])

@section('content')
    <section class="shell">
        <div class="toolbar">
            <div>
                <span class="badge">Admin · Departments</span>
                <h1>Departments</h1>
                <p class="muted">Add a department before assigning it to students or teachers.</p>
            </div>
            <a class="btn small secondary" href="{{ route('admin.dashboard') }}">Back to Admin Dashboard</a>
        </div>

        <div class="cards-2">
            <div class="panel surface-accent">
                <h2>Add department</h2>
                <form method="POST" action="{{ route('admin.departments.store') }}">
                    @csrf
                    <div class="field">
                        <label for="name">Department name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Computer Science and Engineering" required>
                    </div>
                    <div class="field">
                        <label for="code">Department code</label>
                        <input id="code" type="text" name="code" value="{{ old('code') }}" placeholder="CSE" maxlength="20" required>
                    </div>
                    <div class="field">
                        <button type="submit">Add Department</button>
                    </div>
                </form>
            </div>

            <div class="panel">
                <h2>Available departments</h2>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Code</th><th>Students</th><th>Teachers</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($departments as $department)
                            <tr>
                                <td>{{ $department->name }}</td>
                                <td><code>{{ $department->code }}</code></td>
                                <td>{{ $department->student_profiles_count }}</td>
                                <td>{{ $department->staff_profiles_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No departments have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
