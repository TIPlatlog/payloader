<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithMapping; // <<-- Adicione esta interface
use Illuminate\Support\Collection;

ini_set('max_execution_time', 300);
// Adicione a interface WithMapping
class PedidoItemsExport implements FromQuery, WithHeadings, WithChunkReading, WithMapping
{
    protected array $pedidoIds;

    public function __construct(array $pedidoIds)
    {
        $this->pedidoIds = $pedidoIds;
    }

    public function query()
    {
        return Item::query()
                     ->whereIn('pedido_id', $this->pedidoIds)
                     ->with('pedido.rota');
    }

    // Use o WithMapping para mapear os dados da consulta
    public function map($item): array
    {
        // Certifique-se de que cada valor aqui corresponde a um cabeçalho
        $pedido = optional($item->pedido);
        $rota = optional($pedido->rota);

        return [
            // Dados do Item
            $item->item_id,
            $item->codigo_item,
            $item->descricao,
            $item->unidade_3, 
            $item->entregue,
            $item->motivo,
            $pedido->data_entrega,
            
            // Dados do Pedido
            $pedido->pedido_id,
            $pedido->cod_pedido,
            $pedido->cliente,
            $pedido->estatus,
            $pedido->nota_pedido,
            $pedido->nfe,

            
            // Dados da Rota
            $rota->rota_id,
            $rota->codigo_rota,
            $rota->placa_vel,
            $rota->nome_motorista,
            $rota->descricao,
        ];
    }
    
    public function chunkSize(): int
    {
        return 3000;
    }

    public function headings(): array
    {
        return [
            'ID do Item',
            'Código do Item',
            'Descrição do Item',
            'Solicitado',
            'Entregue',
            'Motivo',
            'Data de Entrega',
            'ID do Pedido',
            'Código do Pedido',
            'Cliente',
            'Status do Pedido',
            'Nota do Pedido',
            'NFE',
            'ID da Rota',
            'Código da Rota',
            'Placa do Veículo',
            'Motorista',
            'Plano',
        ];
    }
}