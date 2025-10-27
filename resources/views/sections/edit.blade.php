@extends('layouts.app')

@section('content')
<h1 class="page-title">Edit Section</h1>
<form action="{{ route('sections.update', $section->id) }}" method="POST" class="form-card">
    @csrf @method('PUT')
    <div class="field">
        <label for="name">Name</label>
        <input class="input" id="name" type="text" name="name" value="{{ old('name', $section->name) }}" placeholder="Section name">
    </div>
    <div class="spacer"></div>
    <div class="field">
        <label for="teacher">College</label>
        <input class="input" id="teacher" type="text" name="teacher" value="{{ old('teacher', $section->teacher) }}" placeholder="College name">
    </div>
    <div class="spacer"></div>
    <div class="actions">
        <button type="submit" class="btn primary">Update</button>
        <a href="{{ route('sections.index') }}" class="btn">Cancel</a>
    </div>
</form>
@endsection
