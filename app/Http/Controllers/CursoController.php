<?php
    namespace App\Http\Controllers;

    use Illuminate\Support\Facades\DB;
    use Illuminate\View\View;

    class CursoController extends Controller
    {
        public function index(): View{
            $cursos = DB::select("SELECT * FROM curso");
            
            return view('curso', ['cursos' => $cursos]);
    }
}
?>