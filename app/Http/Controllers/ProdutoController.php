<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    /**
     * Lista todos os produtos (READ)
     */
    public function index(Request $request)
    {
        // Gerenciamento de cookie para última categoria acessada
        $ultimaCategoria = $request->cookie('ultima_categoria');
        
        $query = Produto::query();
        
        // Filtrar por categoria se solicitado
        if ($request->has('categoria') && $request->categoria != '') {
            $query->where('categoria', $request->categoria);
            $ultimaCategoria = $request->categoria;
        }
        
        $produtos = $query->orderBy('created_at', 'desc')->paginate(12);
        $categorias = Produto::select('categoria')->distinct()->pluck('categoria');
        
        return response()
            ->view('produtos.index', compact('produtos', 'categorias', 'ultimaCategoria'))
            ->cookie('ultima_categoria', $ultimaCategoria, 60 * 24 * 30); // 30 dias
    }

    /**
     * Exibe o formulário de criação (CREATE - Formulário)
     */
    public function create()
    {
        return view('produtos.create');
    }

    /**
     * Salva um novo produto (CREATE - Salvamento)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'quantidade' => 'required|integer|min:0',
            'categoria' => 'required|string|max:100',
            'imagem' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'nome.required' => 'O nome do produto é obrigatório.',
            'descricao.required' => 'A descrição do produto é obrigatória.',
            'preco.required' => 'O preço do produto é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número válido.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'categoria.required' => 'A categoria é obrigatória.',
            'imagem.required' => 'A imagem do produto é obrigatória.',
            'imagem.image' => 'O arquivo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve estar no formato JPEG, JPG ou PNG.',
            'imagem.max' => 'A imagem não pode ser maior que 2MB.',
        ]);

        // Upload da imagem
        if ($request->hasFile('imagem')) {
            $imagemPath = $request->file('imagem')->store('produtos', 'public');
            $validated['imagem'] = $imagemPath;
        }

        Produto::create($validated);

        return redirect()
            ->route('produtos.index')
            ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * Exibe os detalhes de um produto (READ - Detalhes)
     */
    public function show(Produto $produto)
    {
        return view('produtos.show', compact('produto'));
    }

    /**
     * Exibe o formulário de edição (UPDATE - Formulário)
     */
    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    /**
     * Atualiza um produto existente (UPDATE - Salvamento)
     */
    public function update(Request $request, Produto $produto)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'quantidade' => 'required|integer|min:0',
            'categoria' => 'required|string|max:100',
            'imagem' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'nome.required' => 'O nome do produto é obrigatório.',
            'descricao.required' => 'A descrição do produto é obrigatória.',
            'preco.required' => 'O preço do produto é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número válido.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'categoria.required' => 'A categoria é obrigatória.',
            'imagem.image' => 'O arquivo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve estar no formato JPEG, JPG ou PNG.',
            'imagem.max' => 'A imagem não pode ser maior que 2MB.',
        ]);

        // Upload da nova imagem (se fornecida)
        if ($request->hasFile('imagem')) {
            // Deletar imagem antiga
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            
            $imagemPath = $request->file('imagem')->store('produtos', 'public');
            $validated['imagem'] = $imagemPath;
        }

        $produto->update($validated);

        return redirect()
            ->route('produtos.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove um produto (DELETE)
     */
    public function destroy(Produto $produto)
    {
        // Deletar imagem do storage
        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->delete();

        return redirect()
            ->route('produtos.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}
