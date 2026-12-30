<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function __invoke(): View
    {
        return view('site.process', ['steps' => ProcessStep::active()->get()]);
    }
}
