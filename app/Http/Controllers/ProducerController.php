<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Producer;
use App\Models\Director;
use App\Models\Review;
use App\Models\ProductionCompany;
use Illuminate\Http\Request;

class ProducerController extends Controller
{
    public function Pindex(){
        $producers = Producer::all();//select *
        return view('producer.index', compact('producers'));
    }
    public function Pcreate(){
        return view('producer.create');
    }
    
    public function Pdetails(int $id){
        $producer = Movie::find($id);
        return view('producer.details',compact('producer'));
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
    //dd($validated);
    Producer::create($validated);
    return redirect('index')->with('success', 'Form submitted successfully');

    }
        
}   
