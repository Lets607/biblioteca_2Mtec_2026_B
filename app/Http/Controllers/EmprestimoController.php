<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprestimo; //IMPLEMENTAR LOGICA NO MODELS EMPRESTIMO
use Carbon\Carbon; //Framework que manipula data e hora

class EmprestimoController extends Controller
{
    //IMPLEMENTAR A LÓGICA DO CONTROLLER E NO ROUTE ADICIONAR A ROTA 
   public function renovar($id)
{
    $emprestimo = Emprestimo::findOrFail($id);

    
    if (!is_null($emprestimo->EMPDTDEVOL)) {
        return redirect()->back()->with('error', 'Este empréstimo já foi finalizado.');
    }

    
    $hoje = Carbon::now()->startOfDay();
    $dataLimite = Carbon::parse($emprestimo->EMPDTPR)->startOfDay();

    if ($hoje->gt($dataLimite)) {
        return redirect()->back()->with('error', 'Renovação disponível apenas para empréstimos em dia.');
    }

    
    if ($emprestimo->vezes_renovado >= 1) { 
        return redirect()->back()->with('error', 'Segunda tentativa de renovação do mesmo empréstimo é bloqueada.');
    }

    
    $emprestimo->EMPDTPR = Carbon::parse($emprestimo->EMPDTPR)->addDays(7); //Adicionado um prazo extra
    $emprestimo->save();

    return redirect()->route('emprestimos.index')->with('success', 'Empréstimo renovado com sucesso!');
} 
}

