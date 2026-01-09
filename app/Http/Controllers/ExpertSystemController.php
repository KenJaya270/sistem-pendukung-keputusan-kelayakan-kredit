<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\Request;
use App\Services\InferenceEngine;

class ExpertSystemController extends Controller
{
    public function form () {

        return view('expert.form');
    }

    public function process(Request $request){

        $facts = $request->only([
            'avg_balance',
            'min_balance',
            'negative_balance_count',
            'total_debit',
            'total_credit',
            'transaction_count',
            'active_months',
        ]);

        $facts = array_map('intval', $facts);
        $rules = Rule::all()->toArray();

        $engine = new InferenceEngine($facts, $rules);

        $result = $engine->run();

        return view('expert.result', compact('facts', 'result'));

    }
}
