<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Pack;
use App\Http\Requests\FormArticleRequest;
use App\Services\FormatagePrixService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(FormatagePrixService $prixFormatter): View
    {
        $articles = Article::with(['categorie', 'packs'])->paginate(4);
        return view('shop.index', [
            'articles' => $articles,
            'prixFormatter' => $prixFormatter
        ]);
    }

    public function show(Article $article, string $slug): View | RedirectResponse
    {
        if ($article->slug !== $slug) {
            return redirect()->route('shop.show', [
                'article' => $article->id,
                'slug' => $article->slug
            ]);
        }
        
        return view('shop.show', compact('article'));
    }

    public function create(): View
    {
        $article = new Article();
        return view('shop.create', [
            'article' => $article,
            'categories' => Categorie::all(['id', 'nom']),
            'packs' => Pack::all(['id', 'nom'])
        ]);
    }

    public function store(FormArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['designation'], '-');
        
        $article = Article::create($data);
        $article->packs()->attach($request->validated('packs', []));
        
        return redirect()->route('shop.show', [
            'article' => $article->id,
            'slug' => $article->slug
        ])->with('success', "L'article est bien sauvegardé");
    }

    public function edit(Article $article): View
    {
        return view('shop.edit', [
            'article' => $article,
            'categories' => Categorie::all(['id', 'nom']),
            'packs' => Pack::all(['id', 'nom'])
        ]);
    }

    public function update(FormArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['designation'], '-');
        
        $article->update($data);
        $article->packs()->sync($request->validated('packs', []));
        
        return redirect()->route('shop.show', [
            'article' => $article->id,
            'slug' => $article->slug
        ])->with('success', "L'article est bien modifié");
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        return redirect()->route('shop.index')->with('success', "L'article a été supprimé");
    }
}