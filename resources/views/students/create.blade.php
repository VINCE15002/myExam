@extends('layouts.app')

@section('content')
<h1 class="page-title">Add Student</h1>
<form action="{{ route('students.store') }}" method="POST" class="form-card">
    @csrf
    <div class="field">
        <label for="full_name">Full Name</label>
        <input class="input" id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" placeholder="e.g. Juan Dela Cruz">
    </div>
    <div class="spacer"></div>
    <div class="field">
        <label for="email">Email</label>
        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="e.g. juan@example.com">
    </div>
    <div class="spacer"></div>
    <div class="field">
        <label for="college">College</label>
        @php
            $colleges = collect($sections)->pluck('teacher')->filter()->unique()->values();
            $oldCollege = old('college');
        @endphp
        <select class="select" id="college" name="college">
            <option value="">Select College</option>
            @foreach ($colleges as $college)
                <option value="{{ $college }}" @if($oldCollege === $college) selected @endif>{{ $college }}</option>
            @endforeach
        </select>
    </div>
    <div class="spacer"></div>
    <div class="field">
        <label for="section_id">Section</label>
        <select class="select" id="section_id" name="section_id" @if(empty($oldCollege)) disabled @endif>
            <option value="">Select Section</option>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}" data-college="{{ $section->teacher }}" @if(old('section_id') == $section->id) selected @endif>{{ $section->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="spacer"></div>
    <div class="actions">
        <button type="submit" class="btn primary">Save</button>
        <a href="{{ route('students.index') }}" class="btn">Cancel</a>
    </div>
</form>
<script>
(function(){
    const collegeSelect = document.getElementById('college');
    const sectionSelect = document.getElementById('section_id');
    if(!collegeSelect || !sectionSelect) return;

    function applyFilter(){
        const chosen = collegeSelect.value || '';
        const options = Array.from(sectionSelect.options);
        // Keep the first placeholder option
        options.forEach((opt, idx) => {
            if(idx === 0) return;
            const col = opt.getAttribute('data-college') || '';
            const match = !chosen || col === chosen;
            opt.hidden = !match;
            if(!match && opt.selected) opt.selected = false;
        });
        // Enable/disable based on college
        sectionSelect.disabled = chosen === '';
        if(sectionSelect.disabled) sectionSelect.value = '';
    }

    collegeSelect.addEventListener('change', applyFilter);
    // Run once on load to respect old values
    applyFilter();
})();
</script>
@endsection
