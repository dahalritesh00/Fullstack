<div>
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $course->name ?? '') }}" required>
    @error('name') <p style="color:red">{{ $message }}</p> @enderror
</div>
<div>
    <label for="duration">Duration</label>
    <input id="duration" name="duration" value="{{ old('duration', $course->duration ?? '') }}" required>
    @error('duration') <p style="color:red">{{ $message }}</p> @enderror
</div>
<div>
    <label for="fee">Fee</label>
    <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" required>
    @error('fee') <p style="color:red">{{ $message }}</p> @enderror
</div>
<div>
    <label for="difficulty">Difficulty</label>
    <input id="difficulty" name="difficulty" value="{{ old('difficulty', $course->difficulty ?? '') }}" required>
    @error('difficulty') <p style="color:red">{{ $message }}</p> @enderror
</div>
