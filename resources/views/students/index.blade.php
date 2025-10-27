@extends('layouts.app')

@section('content')
<h1 class="page-title">Students</h1>
<div class="row" style="margin-bottom:12px; align-items:center; justify-content: space-between;">
    <div class="row" style="align-items:center;">
        <a class="btn primary" href="{{ route('students.create') }}">Add Student</a>
    </div>
    <div class="metrics">
        @php
            $totalStudents = \App\Models\Student::count();
        @endphp
        <div class="metric"><span class="value">{{ $totalStudents }}</span><span class="label">Students</span></div>
    </div>
</div>
<form method="GET" class="form-card" style="margin-bottom:12px;">
    <div class="form-row">
        <input class="input" type="text" name="q" value="{{ request('q') }}" placeholder="Search name or email">
        <select class="select" name="section_id" onchange="this.form.submit()">
            <option value="">All Sections</option>
            @php
                $sectionsList = collect($students)->pluck('section')->filter()->unique('id')->values();
            @endphp
            @foreach($sectionsList as $sec)
                <option value="{{ $sec->id }}" @if(request('section_id') == $sec->id) selected @endif>{{ $sec->name }}</option>
            @endforeach
        </select>
    </div>
</form>
<table class="glass-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>College</th>
            <th>Section</th>
            <th style="width:200px;">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
            $items = $students;
            if(request('q')) {
                $q = strtolower(request('q'));
                $items = $items->filter(function($s) use ($q) {
                    return str_contains(strtolower($s->full_name), $q) || str_contains(strtolower($s->email), $q);
                });
            }
            if(request('section_id')) {
                $items = $items->filter(function($s) { return (string)$s->section_id === (string)request('section_id'); });
            }
        @endphp
        @forelse ($items as $student)
        <tr>
            <td>{{ $student->full_name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->section->teacher }}</td>
            <td>{{ $student->section->name }}</td>
            <td>
                <div class="table-actions">
                    <a class="btn" href="{{ route('students.edit', $student->id) }}">Edit</a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline" class="js-confirm-delete" data-entity="student" data-name="{{ $student->full_name }}">
                        @csrf @method('DELETE')
                        <button class="btn danger" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="muted">No students found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
