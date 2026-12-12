<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show()
    {
        return view('quiz');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'appetite' => 'sometimes|required|in:full,side,drink',
            'taste'   => 'required|in:pedas,gurih,manis',
            'pantang' => 'required|in:bebas,tanpa_santan,vegetarian',
            'budget'  => 'required|in:15000,25000,40000',
        ]);
        session(['quiz.appetite' => $data['appetite'] ?? 'side']);
        unset($data['appetite']);
        $data['budget'] = (int) $data['budget'];

        session(['pref' => $data]);
        session()->forget(['random.result', 'random.locks']);

        return redirect()->route('quiz.result');
    }

    public function result()
    {
        if (!session()->has('quiz.appetite')) {
            return redirect()->route('quiz.show');
        }

        return view('quiz-result', [
            'items' => \App\Support\Menu::quizChoices(session('pref', []), session('quiz.appetite')),
        ]);
    }

    public function skip()
    {
        session(['pref' => ['taste' => 'gurih', 'pantang' => 'bebas', 'budget' => 25000]]);

        return redirect()->route('home');
    }
}
