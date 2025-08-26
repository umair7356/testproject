<?php
namespace App\Http\Controllers;

use App\Models\Box;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class BoxController extends Controller
{
    private $colors = ['red', 'yellow', 'green', 'blue', 'pink', 'grey'];

    public function getColors()
    {
        return response()->json($this->colors);
    }

    public function getBoxes()
    {
        return response()->json(Box::all());
    }

    public function shuffleColors()
    {
       
        $shuffled = $this->colors;
        shuffle($shuffled);
        return response()->json($shuffled);
    }

    public function sortBoxes(Request $request)
    {
        $order = $request->input('colors'); 
        $sorted = Box::all()->sortBy(function ($box) use ($order) {
            return array_search($box->color, $order);
        })->values();

        return response()->json($sorted);
    }
}
