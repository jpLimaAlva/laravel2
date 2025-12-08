@extends('layouts.app')

@section('title', 'Editar Produto - Sistema de Produtos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Editar Produto
                </h4>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="{{ route('produtos.update', $produto) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="nome" class="form-label">
                                <i class="fas fa-tag"></i> Nome do Produto *
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nome') is-invalid @enderror" 
                                id="nome" 
                                name="nome" 
                                value="{{ old('nome', $produto->nome) }}" 
                                required
                            >
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="preco" class="form-label">
                                <i class="fas fa-dollar-sign"></i> Preço (R$) *
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                class="form-control @error('preco') is-invalid @enderror" 
                                id="preco" 
                                name="preco" 
                                value="{{ old('preco', $produto->preco) }}" 
                                required
                            >
                            @error('preco')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">
                            <i class="fas fa-align-left"></i> Descrição *
                        </label>
                        <textarea 
                            class="form-control @error('descricao') is-invalid @enderror" 
                            id="descricao" 
                            name="descricao" 
                            rows="4" 
                            required
                        >{{ old('descricao', $produto->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="categoria" class="form-label">
                                <i class="fas fa-folder"></i> Categoria *
                            </label>
                            <select 
                                class="form-select @error('categoria') is-invalid @enderror" 
                                id="categoria" 
                                name="categoria" 
                                required
                            >
                                <option value="">Selecione uma categoria</option>
                                <option value="Eletrônicos" {{ old('categoria', $produto->categoria) == 'Eletrônicos' ? 'selected' : '' }}>Eletrônicos</option>
                                <option value="Roupas" {{ old('categoria', $produto->categoria) == 'Roupas' ? 'selected' : '' }}>Roupas</option>
                                <option value="Alimentos" {{ old('categoria', $produto->categoria) == 'Alimentos' ? 'selected' : '' }}>Alimentos</option>
                                <option value="Livros" {{ old('categoria', $produto->categoria) == 'Livros' ? 'selected' : '' }}>Livros</option>
                                <option value="Móveis" {{ old('categoria', $produto->categoria) == 'Móveis' ? 'selected' : '' }}>Móveis</option>
                                <option value="Esportes" {{ old('categoria', $produto->categoria) == 'Esportes' ? 'selected' : '' }}>Esportes</option>
                                <option value="Ferramentas" {{ old('categoria', $produto->categoria) == 'Ferramentas' ? 'selected' : '' }}>Ferramentas</option>
                                <option value="Outros" {{ old('categoria', $produto->categoria) == 'Outros' ? 'selected' : '' }}>Outros</option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="quantidade" class="form-label">
                                <i class="fas fa-boxes"></i> Quantidade em Estoque *
                            </label>
                            <input 
                                type="number" 
                                class="form-control @error('quantidade') is-invalid @enderror" 
                                id="quantidade" 
                                name="quantidade" 
                                value="{{ old('quantidade', $produto->quantidade) }}" 
                                min="0"
                                required
                            >
                            @error('quantidade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Imagem atual -->
                    @if($produto->imagem)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-image"></i> Imagem Atual
                            </label>
                            <div>
                                <img 
                                    src="{{ asset('storage/' . $produto->imagem) }}" 
                                    alt="{{ $produto->nome }}" 
                                    class="img-thumbnail"
                                    style="max-height: 200px;"
                                >
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="imagem" class="form-label">
                            <i class="fas fa-image"></i> Nova Imagem (opcional - PNG ou JPG)
                        </label>
                        <input 
                            type="file" 
                            class="form-control @error('imagem') is-invalid @enderror" 
                            id="imagem" 
                            name="imagem" 
                            accept=".png,.jpg,.jpeg"
                            onchange="previewImage(event)"
                        >
                        <small class="text-muted">
                            Deixe em branco para manter a imagem atual. Formatos aceitos: PNG, JPG, JPEG (máximo 2MB)
                        </small>
                        @error('imagem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- Preview da nova imagem -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <p class="text-muted mb-2">Preview da nova imagem:</p>
                            <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-info mt-3" role="alert">
            <i class="fas fa-info-circle"></i> 
            <strong>Dica:</strong> Os campos marcados com * são obrigatórios.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
