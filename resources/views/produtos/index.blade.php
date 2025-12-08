@extends('layouts.app')

@section('title', 'Produtos - Sistema de Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-box"></i> Gerenciamento de Produtos</h2>
    <a href="{{ route('produtos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Produto
    </a>
</div>

<!-- Filtro por categoria -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('produtos.index') }}" class="row g-3">
            <div class="col-md-10">
                <label class="form-label">
                    <i class="fas fa-filter"></i> Filtrar por Categoria
                </label>
                <select name="categoria" class="form-select">
                    <option value="">Todas as categorias</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat }}" {{ request('categoria') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filtrar
                </button>
            </div>
        </form>

        @if($ultimaCategoria)
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-cookie-bite"></i> 
                    Última categoria acessada: <strong>{{ $ultimaCategoria }}</strong>
                </small>
            </div>
        @endif
    </div>
</div>

<!-- Grid de Produtos -->
@if($produtos->count() > 0)
    <div class="row g-4">
        @foreach($produtos as $produto)
            <div class="col-md-4">
                <div class="card produto-card h-100">
                    @if($produto->imagem)
                        <img 
                            src="{{ asset('storage/' . $produto->imagem) }}" 
                            class="card-img-top produto-imagem" 
                            alt="{{ $produto->nome }}"
                        >
                    @else
                        <div class="card-img-top produto-imagem bg-secondary d-flex align-items-center justify-content-center">
                            <i class="fas fa-image fa-3x text-white"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge bg-info">{{ $produto->categoria }}</span>
                        </div>
                        
                        <h5 class="card-title">{{ $produto->nome }}</h5>
                        
                        <p class="card-text text-muted small">
                            {{ Str::limit($produto->descricao, 100) }}
                        </p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="h4 mb-0 text-success">
                                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                                </span>
                                <span class="badge bg-secondary">
                                    Estoque: {{ $produto->quantidade }}
                                </span>
                            </div>
                            
                            <div class="btn-group w-100" role="group">
                                <a 
                                    href="{{ route('produtos.edit', $produto) }}" 
                                    class="btn btn-warning btn-sm"
                                >
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <button 
                                    type="button" 
                                    class="btn btn-danger btn-sm"
                                    onclick="confirmDelete({{ $produto->id }})"
                                >
                                    <i class="fas fa-trash"></i> Excluir
                                </button>
                            </div>

                            <form 
                                id="delete-form-{{ $produto->id }}" 
                                action="{{ route('produtos.destroy', $produto) }}" 
                                method="POST" 
                                class="d-none"
                            >
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginação -->
    <div class="mt-4">
        {{ $produtos->links() }}
    </div>
@else
    <div class="alert alert-info text-center" role="alert">
        <i class="fas fa-info-circle fa-2x mb-3"></i>
        <h5>Nenhum produto cadastrado</h5>
        <p class="mb-0">
            Comece adicionando seu primeiro produto clicando no botão "Novo Produto" acima.
        </p>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function confirmDelete(produtoId) {
        if (confirm('Tem certeza que deseja excluir este produto? Esta ação não pode ser desfeita.')) {
            document.getElementById('delete-form-' + produtoId).submit();
        }
    }
</script>
@endpush
