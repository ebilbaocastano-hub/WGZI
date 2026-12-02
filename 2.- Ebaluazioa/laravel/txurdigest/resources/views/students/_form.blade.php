<div>
    <label for="name">Izen-abizenak</label>
    <input type="text" id="name" name="name" value="{{ old('name', $student->name ?? '') }}" required
        maxlength="100">
    @error('name')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="email">Helbide elektronikoa</label>
    <input type="email" id="email" name="email" value="{{ old('email', $student->email ?? '') }}" required
        maxlength="255">
    @error('email')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="birth_date">Jaiotze-data</label>
    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $student->birth_date ?? '') }}"
        required>
    @error('birth_date')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="city">Udalerria</label>
    <input type="text" id="city" name="city" value="{{ old('city', $student->city ?? '') }}" required
        maxlength="100">
    @error('city')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
</div>
