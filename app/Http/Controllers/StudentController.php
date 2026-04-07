<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'message' => 'Liste des étudiants',
            'data' => $students
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // on récupère les données de la requête
        $validated = $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email|unique:students,email',
        'phone' => 'nullable|min:9'

    ]);
     
     $student = Student::create($validated);

     return response()->json([
        'message' => 'Student created successfully',
        'student' => $student
     ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $student = Student::find($id);
        if(!$student){
            return response()->json([
                'message' => 'Student not found'
             ], 404);
        }

        return response()->json([
            'message' => 'Etudiants trouvé',
            'student' => $student
         ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $student = Student::find($id);

    if (!$student) {
        return response()->json(['message' => 'Étudiant non trouvé'], 404);
    }

    $validated = $request->validate([
        'name' => 'sometimes|required|min:3',
        'email' => 'sometimes|required|email|unique:students,email,' . $id,
        'phone' => 'nullable|min:9'
    ]);

    $student->update($validated);

    return response()->json([
        'message' => 'Student mis à jour avec succès',
        'data' => $student
    ]);
}
    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $student = Student::find($id);

    if (!$student) {
        return response()->json(["message" => "Cet étudiant n'existe pas"], 404);
    }

    $student->delete();

    return response()->json(["message" => "Supprimé avec succès"]);
}
}
