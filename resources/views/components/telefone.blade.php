<div class="telefone">
    <div class="content">
        <label for="telefone{{ $index }}">Telefone</label>
        <input type="tel" name="telefone[]" id="telefone{{ $index }}" required value="{{ $item['telefone']??old('telefone.'.$index) }}" class="tel">
        <input type="hidden" name="telefone_id[]" value="{{ $item['id']??old('telefone_id'.$index) }}">
    </div>
</div>
