@extends('layouts.app')

@section('content')
<h1 class="page-title">Add Section</h1>
<form action="{{ route('sections.store') }}" method="POST" class="form-card">
    @csrf
    <div class="field">
        <label for="name">Section</label>
        <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. 10 - Einstein">
    </div>
    <div class="spacer"></div>
    <div class="field">
        <label for="teacher">College</label>
        <input class="input" id="teacher" type="text" name="teacher" value="{{ old('teacher') }}" placeholder="e.g. College of Engineering">
    </div>
    <div class="spacer"></div>
    <div class="actions">
        <button type="submit" class="btn primary">Save</button>
        <a href="{{ route('sections.index') }}" class="btn">Cancel</a>
    </div>
</form>
@endsection
