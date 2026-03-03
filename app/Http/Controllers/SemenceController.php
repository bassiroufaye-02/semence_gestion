<?php

namespace App\Http\Controllers;
use App\Models\Semence;
use Illuminate\Http\Request;

class SemenceController extends Controller
{
    public function index()
 {
 $semences = Semence::all();
 return view('semences.index', compact('semences'));
 }
 public function create()
 {
 return view('semences.create');
 }
 public function store(Request $request)
 {
 $data = $request->except('_token'); // Supprimer _token des données nvoyées
 $request->validate([
 'nom' => 'required',
 'type' => 'required',
 'description' => 'required',
 'quantite' => 'required|integer',
 'date_achat' => 'required|date',
 ]);
 Semence::create($data);
 return redirect()->route('semences.index');
 }
 public function edit($id)
 {
 $semence = Semence::findOrFail($id);
 return view('semences.edit', compact('semence'));
 }
 public function update(Request $request, $id)
 {
 $request->validate([

    'nom' => 'required',
    'type' => 'required',
    'description' => 'required',
    'quantite' => 'required|integer',
    'date_achat' => 'required|date',
]);
 $semence = Semence::findOrFail($id);
 $semence->update($request->all());
 return redirect()->route('semences.index');
 }
 public function destroy($id)
 {
 $semence = Semence::findOrFail($id);
 $semence->delete();
 return redirect()->route('semences.index');
 }
}




