<div>
    <label for="name">Kodea</label>

    <input type="text" id="name" name="name" value="{{ old('name', $module->code ?? '') }}" required
        maxlength="20">
    @error('name')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="email">Irakaslea</label>

    <select id="teacher_id" name="teacher_id" required>
        <option value="">-- Aukeratu irakasle bat --</option>

        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $module->teacher_id ?? '') == $teacher->id)>
                {{ $teacher->name }}
            </option>
        @endforeach

    </select>
    @error('teacher_id')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
</div>
