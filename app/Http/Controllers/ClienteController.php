<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();

        return view('clientes.index', [
            'clientes' => $clientes,
        ]);
    }

    public function exportar()
    {
        $clientes = Cliente::all();

        return response()->streamDownload(function () use ($clientes) {
            $ficheiro = fopen('php://output', 'w');

            fwrite($ficheiro, "\xEF\xBB\xBF");

            fputcsv($ficheiro, ['ID', 'Nome', 'Email', 'Telefone'], ';');

            foreach ($clientes as $cliente) {
                fputcsv($ficheiro, [
                    $cliente->id,
                    $cliente->nome,
                    $cliente->email,
                    $cliente->telefone,
                ], ';');
            }

            fclose($ficheiro);
        }, 'clientes.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'min:3', 'max:100', 'regex:/^[\pL\s]+$/u'],
            'email' => ['required', 'email', 'unique:clientes,email'],
            'telefone' => ['required', 'regex:/^[0-9+\s]{9,15}$/'],
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 letras.',
            'nome.regex' => 'O nome só pode ter letras e espaços.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Escreve um email válido.',
            'email.unique' => 'Este email já está registado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.regex' => 'Escreve um telefone válido, só números.',
        ]);

        Cliente::create($dados);

        return redirect('/clientes');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', [
            'cliente' => $cliente,
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $dados = $request->validate([
            'nome' => ['required', 'min:3', 'max:100', 'regex:/^[\pL\s]+$/u'],
            'email' => ['required', 'email', Rule::unique('clientes', 'email')->ignore($cliente->id)],
            'telefone' => ['required', 'regex:/^[0-9+\s]{9,15}$/'],
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 letras.',
            'nome.regex' => 'O nome só pode ter letras e espaços.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Escreve um email válido.',
            'email.unique' => 'Este email já está registado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.regex' => 'Escreve um telefone válido, só números.',
        ]);

        $cliente->update($dados);

        return redirect('/clientes');
    }

    public function destroy(Cliente $cliente)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $cliente->delete();

        return redirect('/clientes');
    }
}
