@extends('layouts.app')

@section('content')
<h1 class="page-title">Sections</h1>
<div class="row" style="margin-bottom:12px; align-items:center; justify-content: space-between;">
    <div class="row" style="align-items:center;">
        <a class="btn primary" href="{{ route('sections.create') }}">Add Section</a>
    </div>
    <div class="metrics">
        @php
            $totalSections = \App\Models\Section::count();
        @endphp
        <div class="metric"><span class="value">{{ $totalSections }}</span><span class="label">Sections</span></div>
    </div>
</div>
<form method="GET" class="form-card" style="margin-bottom:12px;">
    <div class="form-row">
        <input class="input" type="text" name="q" value="{{ request('q') }}" placeholder="Search section or college">
        <select class="select" name="teacher" onchange="this.form.submit()">
            <option value="">All Colleges</option>
            @php
                $teachers = collect($sections)->pluck('teacher')->filter()->unique()->values();
            @endphp
            @foreach($teachers as $t)
                <option value="{{ $t }}" @if(request('teacher') === $t) selected @endif>{{ $t }}</option>
            @endforeach
        </select>
    </div>
</form>
<table class="glass-table">
    <thead>
        <tr>
            <th>Section</th>
            <th>College</th>
            <th style="width:180px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @php
            $items = $sections;
            if(request('q')) {
                $q = strtolower(request('q'));
                $items = $items->filter(function($s) use ($q) {
                    return str_contains(strtolower($s->name), $q) || str_contains(strtolower($s->teacher), $q);
                });
            }
            if(request('teacher')) {
                $items = $items->where('teacher', request('teacher'));
            }
        @endphp
        @forelse ($items as $section)
        <tr>
            <td>{{ $section->name }}</td>
            <td>{{ $section->teacher }}</td>
            <td>
                <div class="table-actions">
                    <a class="btn" href="{{ route('sections.edit', $section->id) }}">Edit</a>
                    <form action="{{ route('sections.destroy', $section->id) }}" method="POST" style="display:inline" class="js-confirm-delete" data-entity="section" data-name="{{ $section->name }}">
                        @csrf @method('DELETE')
                        <button class="btn danger" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="muted">No sections found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
