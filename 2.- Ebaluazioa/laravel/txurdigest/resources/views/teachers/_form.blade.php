<div>
    <label for="name">Izen-abizenak</label>
    <input type="text" id="name" name="name" value="{{ old('name', $teacher->name ?? '') }}" required
        maxlength="100">
    @error('name')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="email">Helbide elektronikoa</label>
    <input type="email" id="email" name="email" value="{{ old('email', $teacher->email ?? '') }}" required
        maxlength="255">
    @error('email')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
</div>
