<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $ideas = [];

        if ($request->has('search')) {
            $ideas = Idea::where(function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->search.'%')->orWhere('description', 'like', '%'.$request->search.'%');
            })->where('user_id', '=', $user->id)->get();
        } else {
            $ideas = $user->ideas;
        }

        return view('pages.dashboard', ['ideas' => $ideas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // redirige sur le vue de création d'une idée
        return view('ideas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['string', 'required', 'min:5', 'max:100',
                Rule::unique('ideas')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                }),
            ],
            'description' => ['string', 'required'],
        ]);

        $user = Auth::user();

        // ajoute l'idée à la liste d'idées de l'utilisateur connecté
        $user->ideas()->create($validated);

        // redirection sur la liste des idées
        return redirect()->route('ideas.index')->with('success', 'Votre idée a bien été prise en compte !');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        $this->authorize('update', $idea);

        // redirige sur la vue de modification d'une idée
        return view('ideas.edit', ['idea' => $idea]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea)
    {
        $validated = $request->validate([
            'title' => ['string', 'required', 'min:5', 'max:100',
                Rule::unique('ideas')->where(function ($query) {
                    return $query->where('user_id', Auth::id());
                })->ignore($idea->id),
            ],
            'description' => ['string', 'required'],
        ]);

        // met à jour l'idée
        $idea->update($validated);

        // redirection sur la liste des idées
        return redirect()->route('ideas.index')->with('success', 'Votre idée a bien été modifiée !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        // supprime l'idée
        $idea->delete();

        return back()->with('success', 'Votre idée a bien été supprimée :(');
    }
}
