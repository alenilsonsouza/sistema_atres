<div class="endereco">
    <div class="form-grid">
        <div class="inputItem column">
            <h3>Endereço</h3>
            <input type="hidden" name="endereco_id[]" value="{{ $item['id']??old('endereco_id'.$index) }}">
        </div>
        <div class="inputItem">
            <label for="cep1">CEP</label>
            <input type="text" name="cep[]" id="cep1" required value="{{ $item['cep']??old('cep.'.$index) }}" class="cep" maxlength="8" minlength="8">
        </div>
        <div class="inputItem">
            <label for="logradouro1">Logradouro</label>
            <input type="text" name="logradouro[]" id="logradouro1" required value="{{ $item['logradouro']??old('logradouro.'.$index) }}"
                class="logradouro">
        </div>
        <div class="inputItem">
            <label for="numero1">Número</label>
            <input type="text" name="numero[]" id="numero1" value="{{ $item['numero']??old('numero.'.$index) }}" class="numero">
        </div>
        <div class="inputItem">
            <label for="complemento1">Complemento</label>
            <input type="text" name="complemento[]" id="complemento1" value="{{ $item['complemento']??old('complemento.'.$index) }}"
                class="complemento">
        </div>
        <div class="inputItem">
            <label for="bairro1">Bairro</label>
            <input type="text" name="bairro[]" id="bairro1" required value="{{ $item['bairro']??old('bairro.'.$index) }}" class="bairro">
        </div>
        <div class="inputItem">
            <label for="cidade1">Cidade</label>
            <input type="text" name="cidade[]" id="cidade1" required value="{{ $item['cidade']??old('cidade.'.$index) }}" class="cidade">
        </div>
        <div class="inputItem">
            <label for="estado1">Estado</label>
            <select name="estado[]" id="estado1" class="estado">
                @foreach ($estados as $estado)
                    <option value="{{ $estado->uf }}" {{ old('estado.'.$index) == $estado->uf ||  isset($item['estado']) && $item['estado'] == $estado->uf ? 'selected' : '' }}>
                        {{ $estado->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="inputItem">
            <label for="estado1">Tipo</label>
            <select name="tipo[]" id="tipo1">
                <option value="RESIDENCIAL" {{ old('tipo.'.$index) == 'RESIDENCIAL' || isset($item['tipo']) && $item['tipo'] == 'RESIDENCIAL' ? 'selected' : '' }}>RESIDENCIAL</option>
                <option value="COMERCIAL" {{ old('tipo.'.$index) == 'COMERCIAL' || isset($item['tipo']) && $item['tipo'] == 'COMERCIAL' ? 'selected' : '' }}>COMERCIAL</option>
            </select>
        </div>
    </div>

</div>
