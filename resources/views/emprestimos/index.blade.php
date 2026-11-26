@foreach($emprestimos as $emprestimo)
    <tr>
        <td>{{ $emprestimo->livro->titulo }}</td>
        <td>{{ \Carbon\Carbon::parse($emprestimo->data_limite)->format('d/m/Y') }}</td>
        <td>
            {{-- Critério: Apenas para empréstimos em dia e ativos --}}
            @if(is_null($emprestimo->data_devolucao) && \Carbon\Carbon::now()->startOfDay()->lte(\Carbon\Carbon::parse($emprestimo->data_limite)->startOfDay()))
                <form action="{{ route('emprestimos.renovar', $emprestimo->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary btn-sm">Renovar</button>
                </form>
            @else
                <span class="text-muted">Indisponível</span>
            @endif
        </td>
    </tr>
@endforeach