<?php
    namespace App\Http\Controllers;

    use Illuminate\Support\Facades\DB;
    use Illuminate\View\View;

    class UserController extends Controller
    {
        public function getAllUsers(){
            $users = $this->getAllUsers();
            return view('user', ['users' => $users]);
        }
        public function index(): View{
            $users = DB::select("SELECT * FROM user");
            return view('user', ['users' => $users]);
        }
        public function edit(): View {
            return view('edit');
        }

        public function update(): View {
            $data = $_POST;


            DB::update("UPDATE user SET name = ?, lastname = ? WHERE id = ?", [$data['name'], $data['lastname']]);

            return view('user', ['users' => $this->getAllUsers()]);
        }
}
?>