<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;
// use Illuminate\Support\Facades\Auth; // Removido pois não há login

class GameController extends Controller
{
    // --- ADICIONADO: CONSTRUCT E NEW ---
    
    public function __construct()
    {
        // Construtor vazio apenas para constar
    }

    public function new()
    {
        // Método new apenas para constar
        return true;
    }

    // -----------------------------------

    // Helper para simular um ID de usuário
    private function getUserId() {
        return 1; 
    }

    // 1. TELA INICIAL (SELEÇÃO/CRIAÇÃO)
    public function index()
    {
        $characters = Character::all(); 
        return view('game.index', compact('characters'));
    }

    public function create()
    {
        return redirect()->route('character.index');
    }

    // 2. SALVAR NOVO PERSONAGEM
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:20',
            'class' => 'required|string',
        ]);

        $stats = $this->getClassStats($request->class);

        $character = Character::create([
            'user_id' => $this->getUserId(),
            'name' => $request->name,
            'class' => $request->class,
            'avatar' => $request->avatar ?? 'img/default-avatar.png',
            'level' => 1, 'exp' => 0, 'gold' => 100, 'potions' => 3,
            'hp' => $stats['hp'], 'mp' => $stats['mp'],
            'attack' => $stats['attack'], 'defense' => $stats['defense'],
            'speed' => $stats['speed'],
            'special_attack' => $stats['sp_atk'] ?? 10,
            'special_defense' => $stats['sp_def'] ?? 10,
        ]);

        // IMPORTANTE: Retorna JSON para o AJAX do front-end funcionar
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'id' => $character->id,
                'redirect_url' => route('character.tutorial', $character->id),
                'message' => 'Herói forjado com sucesso!'
            ]);
        }

        return redirect()->route('character.tutorial', $character->id);
    }

    // 3. TELA DE INTRODUÇÃO (PROFECIA)
    public function tutorial($id)
    {
        $character = Character::findOrFail($id);
        return view('game.tutorial', compact('character'));
    }

    // 4. TELA DE ALOCAÇÃO DE PONTOS
    public function allocate($id)
    {
        $character = Character::findOrFail($id);
        return view('game.allocate', compact('character'));
    }

    // 5. SALVAR PONTOS
    public function storeAllocation(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        
        $character->hp += $request->input('hp', 0);
        $character->mp += $request->input('mp', 0);
        $character->attack += $request->input('attack', 0);
        $character->defense += $request->input('defense', 0);
        $character->speed += $request->input('speed', 0);
        $character->special_attack += $request->input('special_attack', 0);
        $character->special_defense += $request->input('special_defense', 0);
        
        $character->save();

        return redirect()->route('character.play', $character->id);
    }

    // 6. FASES DE BATALHA
    public function play($id)
    {
        $character = Character::findOrFail($id);
        return view('game.play', compact('character'));
    }

    public function play2($id)
    {
        $character = Character::findOrFail($id);
        return view('game.play2', compact('character'));
    }
    
    public function play3($id)
    {
        $character = Character::findOrFail($id);
        return view('game.play3', compact('character'));
    }

    // 7. SALVAR PROGRESSO (AJAX)
    public function saveProgress(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        // Atualiza apenas os campos permitidos
        $character->update($request->only(['hp','mp','exp','level','gold','potions']));
        return response()->json(['success' => true]);
    }

    // 8. LOJA
    public function shop($id, Request $request)
    {
        $character = Character::findOrFail($id);
        $next_stage = $request->query('next_stage', 'play2'); 
        return view('game.shop', compact('character', 'next_stage'));
    }

    // 9. COMPRAR ITEM
    public function buyItem(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        $itemId = $request->input('itemId');

        // Catálogo de Itens
        $items = [
            // Consumíveis
            'potion' => ['name' => 'Poção de Vida', 'cost' => 50, 'effect' => 'potions', 'val' => 1],
            'elixir' => ['name' => 'Elixir de Mana', 'cost' => 75, 'effect' => 'mp', 'val' => 50],
            'ration' => ['name' => 'Ração de Viagem', 'cost' => 100, 'effect' => 'hp', 'val' => 20],
            'mead'   => ['name' => 'Hidromel', 'cost' => 75, 'effect' => 'mp', 'val' => 50],
            'berserker_shroom' => ['name' => 'Cogumelo Berserker', 'cost' => 300, 'effect' => 'attack', 'val' => 10],

            // Armas
            'shortsword' => ['name' => 'Espada Curta', 'cost' => 150, 'effect' => 'attack', 'val' => 5],
            'daneaxe'    => ['name' => 'Machado Dinamarquês', 'cost' => 500, 'effect' => 'attack', 'val' => 15],
            'sword2'     => ['name' => 'Lâmina de Aço', 'cost' => 400, 'effect' => 'attack', 'val' => 12],

            // Armaduras
            'roundshield' => ['name' => 'Escudo Redondo', 'cost' => 150, 'effect' => 'defense', 'val' => 5],
            'chainmail'   => ['name' => 'Cota de Malha', 'cost' => 450, 'effect' => 'defense', 'val' => 12],
            'armor1'      => ['name' => 'Peitoral de Placas', 'cost' => 500, 'effect' => 'defense', 'val' => 15],

            // Relíquias
            'mjolnir_pendant' => ['name' => 'Amuleto de Thor', 'cost' => 800, 'effect' => 'special_defense', 'val' => 10],
            'wolf_cloak'      => ['name' => 'Manto de Lobo', 'cost' => 1000, 'effect' => 'hp', 'val' => 15],
            'sea_map'         => ['name' => 'Mapa do Mar', 'cost' => 400, 'effect' => 'speed', 'val' => 10],
            'draupnir'        => ['name' => 'Anel de Draupnir', 'cost' => 5000, 'effect' => 'all', 'val' => 20],
        ];

        if (!isset($items[$itemId])) {
            return response()->json(['success' => false, 'message' => 'Item inválido']);
        }

        $item = $items[$itemId];

        if ($character->gold < $item['cost']) {
            return response()->json(['success' => false, 'message' => 'Ouro insuficiente']);
        }

        // Compra
        $character->gold -= $item['cost'];
        
        // Aplica Efeito
        if ($item['effect'] === 'all') {
            $character->attack += $item['val'];
            $character->defense += $item['val'];
            $character->special_attack += $item['val'];
            $character->special_defense += $item['val'];
            $character->speed += $item['val'];
        } else {
            $stat = $item['effect'];
            // Se for potion, soma a quantidade, se for stat, soma o valor
            $character->$stat += $item['val'];
        }
        
        $character->save();

        return response()->json([
            'success' => true, 
            'message' => $item['name'] . ' comprado!', 
            'newGold' => $character->gold, 
            'newStats' => $character->fresh()
        ]);
    }

    // Métodos Auxiliares
    public function update(Request $request, $id) {
        $character = Character::findOrFail($id);
        $character->name = $request->name;
        $character->save();
        return response()->json(['success' => true]);
    }

    public function destroy($id) {
        Character::destroy($id);
        return response()->json(['success' => true]);
    }

    // Stats Iniciais das Classes
    private function getClassStats($class) {
        switch($class) {
            case 'berserker': return ['hp' => 95, 'mp' => 20, 'attack' => 90, 'defense' => 30, 'speed' => 40, 'sp_atk' => 10, 'sp_def' => 20];
            case 'huscarl':   return ['hp' => 100, 'mp' => 30, 'attack' => 60, 'defense' => 80, 'speed' => 30, 'sp_atk' => 20, 'sp_def' => 40];
            case 'mercenary': return ['hp' => 70, 'mp' => 40, 'attack' => 70, 'defense' => 40, 'speed' => 70, 'sp_atk' => 30, 'sp_def' => 30];
            case 'hunter':    return ['hp' => 50, 'mp' => 50, 'attack' => 80, 'defense' => 20, 'speed' => 85, 'sp_atk' => 40, 'sp_def' => 20];
            case 'seer':      return ['hp' => 40, 'mp' => 100, 'attack' => 20, 'defense' => 20, 'speed' => 60, 'sp_atk' => 90, 'sp_def' => 80];
            case 'navigator': return ['hp' => 60, 'mp' => 60, 'attack' => 55, 'defense' => 40, 'speed' => 75, 'sp_atk' => 50, 'sp_def' => 50];
            // Fallbacks para classes antigas se existirem
            default:          return ['hp' => 70, 'mp' => 50, 'attack' => 50, 'defense' => 50, 'speed' => 50, 'sp_atk' => 50, 'sp_def' => 50];
        }
    }
}