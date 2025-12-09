<div class="email">
    <div class="content">
        <label for="email{{ $index }}">E-mail</label>
        <input type="email" name="email[]" id="email{{ $index }}" required value="{{ $item['nome']??old('email.' . $index) }}">
        <input type="hidden" name="email_id[]" value="{{ $item['id']??old('email_id'.$index) }}" />
    </div>
</div>
