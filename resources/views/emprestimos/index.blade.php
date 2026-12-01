@foreach($emprestimos as $emprestimo)
    <tr>
        {{-- Ajuste para o nome correto do relacionamento ou coluna do livro --}}
        <td>{{ $emprestimo->livro->titulo ?? 'Livro #' . $emprestimo->EMPLIVRO }}</td>
        
        {{-- Exibe a data limite formatada usando a coluna correta --}}
        <td>{{ \Carbon\Carbon::parse($emprestimo->EMPDTLIMITE)->format('d/m/Y') }}</td>
        
        <td>
            {{-- Validação agrupada: Ativo + Em dia + Menos de 1 renovação --}}
            @if(is_null($emprestimo->EMPDTDEVOL) && \Carbon\Carbon::now()->startOfDay()->lte(\Carbon\Carbon::parse($emprestimo->EMPDTLIMITE)->startOfDay()) && $emprestimo->vezes_renovado < 1)
                
                <form action="{{ route('emprestimos.renovar', $emprestimo->EMPCODIGO) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('POST') 
                    <button type="submit" class="btn btn-sm btn-primary">Renovar</button>
                </form>

            @else
                <span class="text-muted">Não renovável</span>
            @endif
        </td>
    </tr>
@endforeach