<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(){
        $movies = Movie::all();//select * from contacts
        return view('movie.index', compact('movies'));
    }
    
    public function create(){
        $movies = Movie::all();//select * from contacts
        return view('movie.create', compact('movies'));
    }
    
    public function details(int $id){
        $movie = Movie::find($id);
        return view('movie.details',compact('movie'));
    }
    public function store(Request $request)
    {
        // Validate the submitted form
        $validated = $request->validate([
            'movie_name' => 'required|string|max:255',
            'movie_cost' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'movie_length' => 'required|integer|min:1',
            'earning' => 'required',

            'genre' => 'required|string|max:100',

            'producer_id' => 'required|exists:producers,id',
            'director_id' => 'required|exists:directors,id',
            'production_company_id' => 'required|exists:production_companies,id',

            'poster' => 'nullable',
        ]);

            // Store the poster if one was uploaded
    if ($request->hasFile('poster')) {

        $posterPath = $request->file('poster')->store(
            'movie-posters',
            'public'
        );

        $validated['poster'] = $posterPath;
    }

    //dd($validated);
    Movie::create($validated);
    return redirect('index')->with('success', 'Form submitted successfully');

    }
        
}   
