<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class PedidoItemsExports implements FromCollection, WithHeadings
{
    protected array $pedidoIds;

    public function __construct(array $pedidoIds)
    {
        $this->pedidoIds = $pedidoIds;
    }

    public function collection(): Collection
    {
        return Item::whereIn('pedido_id', $this->pedidoIds)
                   ->get(['item_id', 'codigo_item', 'descricao', 'entregue', 'motivo']);
    }

    public function headings(): array
    {
        return ['ID', 'Código', 'Descrição', 'Entregue', 'Motivo'];
    }
}
