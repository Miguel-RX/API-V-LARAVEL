<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;  

class ApiController extends Controller {

    public function traerDatos(){


        $client = new Client();

        // Traer los primeros 1000 Pokémon directamente
        $response = $client->request('GET', 'https://pokeapi.co/api/v2/pokemon/');
        $data = json_decode($response->getBody(), true);

        // Mapear nombre e imagen
        $pokemones = collect($data['results'])->map(function ($pokemon) {
            preg_match('/\/pokemon\/(\d+)\//', $pokemon['url'], $matches);
            $id = $matches[1];

            return [
                'name' => $pokemon['name'],
                'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png"
            ];
        });

        return view('welcome', compact('pokemones'));


}
}
?>