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
            ->get()
            ->map(function ($item) {
                // Mapeia os dados para corresponderem aos cabeçalhos e formata-os
                return [
                    'ID' => $item->item_id, 
                    'Código' => $item->codigo_item,
                    'Descrição' => $item->descricao,
                    'Entregue' => $item->entregue,
                    'Motivo' => $item->motivo,
                ];
            });
    }

    public function headings(): array
    {
        // Certifique-se de que os cabeçalhos correspondam exatamente às chaves do array acima
        return [
            'ID', 
            'Código', 
            'Descrição', 
            'Entregue', 
            'Motivo'
        ];
    }
}