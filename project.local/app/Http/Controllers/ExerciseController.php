<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Topic;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        $topics = Topic::with(['exercises'])->orderBy('id')->get();
        $firstExercise = Exercise::with(['answer', 'clue'])->orderBy('id')->first();
        
        return view('index', compact('topics', 'firstExercise'));
    }
    
    public function show($id)
    {
        $exercise = Exercise::with(['answer', 'clue'])->findOrFail($id);
        
        return response()->json([
            'id' => $exercise->id,
            'name' => $exercise->name,
            'text' => $exercise->text,
            'code_template' => $exercise->code_template,
        ]);
    }
    
    public function checkAnswer(Request $request, $id)
    {
        $request->validate([
            'answer' => 'required|string',
        ]);
        
        $exercise = Exercise::with(['answer', 'clue'])->findOrFail($id);
        $userAnswer = trim($request->answer);
        $isCorrect = false;
        
        if ($exercise->answer) {
            $correctAnswer = trim($exercise->answer->answer);
            $isCorrect = strtolower($userAnswer) === strtolower($correctAnswer);
        }
        
        return response()->json([
            'correct' => $isCorrect,
            'user_answer' => $userAnswer,
        ]);
    }
    
    public function getClue($id)
    {
        $exercise = Exercise::with(['clue'])->findOrFail($id);
        
        return response()->json([
            'clue' => $exercise->clue->text ?? 'Подсказка не найдена'
        ]);
    }

public function getNextExercise($id)
    {
        try {
            $currentExercise = Exercise::findOrFail($id);
            
            // Ищем следующее упражнение в той же теме
            $nextExercise = Exercise::where('topic_id', $currentExercise->topic_id)
                ->where('id', '>', $currentExercise->id)
                ->orderBy('id')
                ->first();
            
            // Если нет следующего в этой теме, берем первую из следующей темы
            if (!$nextExercise) {
                $nextTopic = Topic::where('id', '>', $currentExercise->topic_id)
                    ->orderBy('id')
                    ->first();
                    
                if ($nextTopic) {
                    $nextExercise = Exercise::where('topic_id', $nextTopic->id)
                        ->orderBy('id')
                        ->first();
                }
            }
            
            if ($nextExercise) {
                return response()->json([
                    'success' => true,
                    'next_exercise' => [
                        'id' => $nextExercise->id,
                        'name' => $nextExercise->name
                    ]
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Это последнее упражнение'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Не удалось получить следующее упражнение'
            ], 500);
        }
    }

}
