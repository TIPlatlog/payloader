<?php

namespace App\Http\Controllers;
use App\Models\Rota;
use Illuminate\Http\Request;
use App\Models\Cliente2;
use App\Models\Pedido2;
use App\Models\Item2;
use App\Models\Formulario2;
class MainController extends Controller
{
    public function storePod(Request $json)
    {     
            $data=$json->all();
            $insert = new Rota();
            $insert->data_planejada=$data['planned_date'];
            $insert->descricao=$data['description'];
            $insert->token=$data['scenario_token'];
            $insert->placa_vel=$data['vehicle_code'];
            $insert->cnpj=$data['employer_code'];
            $insert->numero_da_viag=$data['trip_number'];
            $insert->id_rota=$data['route_id'];
            $insert->nome_motorista=$data['driver_name'];
            $insert->email_motorista=$data['driver_email'];
            $insert->dni=$data['driver_dni'];
            $insert->cnh =$data['driver_license_number'];
            $insert->nome_fantasia=$data['address_name'];
            $insert->cep=$data['address_postal_code'];
            $insert->pais= $data['address_country'];
            $insert->tempo_total_planejado=$data['planned_service_time'];
            $insert->eta=$data['eta_approved'];
            $insert->janela_de_servico1 =$data['time_window']['start'];
            $insert->janela_de_servico2 =$data['time_window']['end'];
            $insert->chegada_rastreadaD=date('d/m/Y',strtotime($data['tracked_arrival']));
            $insert->chegada_rastreadaH=date('H:i:s',strtotime($data['tracked_arrival']));
            $insert->saida_rastreadaD=date('d/m/Y',strtotime($data['tracked_leave']));
            $insert->saida_rastreadaH=date('H:i:s',strtotime($data['tracked_leave']));
            $insert->chegada_visitaD=date('d/m/Y',strtotime($data['visit_arrival']));
            $insert->chegada_visitaH=date('H:i:s',strtotime($data['visit_arrival']));
            $insert->saida_visitaD=date('d/m/Y',strtotime($data['visit_leave']));
            $insert->saida_visitaH=date('H:i:s',strtotime($data['visit_leave']));
            $insert->responsavel_receb=$data['custom_fields'][0]['value'];
            $insert->documento=$data['custom_fields'][1]['value'];
            $insert->codigo_rota=$data['route_code'];
            $insert->identificador=$data['planned_date'].$data['route_id'].$data['trip_number'].$data['address_code'];
            $insert->save();

            //inseert tabela cliente
            $codigo=Cliente::where($data['address_code']);
            if (!$codigo) {
            $insertCliente = new Cliente();
            $insertCliente->codigo=$data['address_code'];
            $insertCliente->nome=$data['address_name'];
            $insertCliente->save();

    }

    //insert tabela pedidos
    foreach ($data['orders'] as $order) {
        $insertPedido = new Pedido();
         $insertPedido->rota_id = $insert->rota_id;
        $insertPedido->cliente= $order['client_name'];
        $insertPedido->cod_pedido = $order['code'];
        $insertPedido->nota_pedido = $order['alt_code'];
        $insertPedido->email = $order['contact_email'];
        $insertPedido->data_entrega = date('d/m/Y',strtotime($order['delivery_date']));
        $insertPedido->data_descarga = date('d/m/Y',strtotime($order['deploy_date']));
        $insertPedido->estatus = ($order['status'] == 'approved' ? 'Aprovado' : ($order['status'] == 'partial' ? 'Parcial' : ($order['status'] == 'pending' ? 'Pendente' : ($order['status'] == 'rejected' ? 'Rejeitado' : 'estatus não definido'))));
        $insertPedido->unidades= $order['units_3'];
        $insertPedido->nfe = $order['custom_9'];
        $insertPedido->save();
        
         //insert na tabela de items;
    
        foreach($order['items'] as $item){

        $insertItem = new Item();
        $insertItem->pedido_id = $insertPedido->pedido_id;
        $insertItem->codigo_item = $item['code'];
        $insertItem->descricao = $item['description'];
        $insertItem->unidade_1 = $item['units_1'];
         $insertItem->unidade_2 = $item['units_2'];
          $insertItem->unidade_3 = $item['units_3'];
        $insertItem->estatus = ($item['status'] == 'approved' ? 'Aprovado' : ($item['status'] == 'partial' ? 'Parcial' : ($item['status'] == 'pending' ? 'Pendente' : ($item['status'] == 'rejected' ? 'Rejeitado' : 'Estatus não cadastrado'))));
        $insertItem->entregue = $item['delivered_units'];
        $insertItem->motivo = $item['reason'];
        $insertItem->codigo_motivo = $item['reason_code'];
        $insertItem->save();
    }


    }





}


    public function form(Request $json){

        $dados=$json->all();
        if( $dados[0]['form_data'][0]['forms'][0]['value']['value_options'][0]['value'] === 'SIM---CLIENTE-IRÁ-MEDIR-A-TEMPERATURA' || $dados[0]['form_data'][0]['forms'][0]['value']['value_options'][0]['value'] === 'NÃO---CLIENTE-NÃO-IRÁ-MEDIR-A-TEMPERATURA') {
            $insert_form= new Formulario();
            $insert_form->cliente_deseja_medir_temp = $dados[0]['form_data'][0]['forms'][0]['value']['value_options'][0]['value'];
            $insert_form->temp_cong = $dados[0]['form_data'][1]['forms'][0]['value']['value_options'][0]['value'];
            $insert_form->temp_resfr = $dados[0]['form_data'][1]['forms'][1]['value']['value_options'][0]['value'];
            $insert_form->temp_bau_cong = $dados[0]['form_data'][1]['forms'][2]['value']['value_options'][0]['value'];
            $insert_form->temp_bau_resfr = $dados[0]['form_data'][1]['forms'][3]['value']['value_options'][0]['value'];
            $insert_form->caminhao_limpo = $dados[0]['form_data'][1]['forms'][4]['value']['value_options'][0]['value'];
            $insert_form->equipe_uniformizada = $dados[0]['form_data'][1]['forms'][5]['value']['value_options'][0]['value'];
            $insert_form->equipe_possui_equipa = $dados[0]['form_data'][1]['forms'][6]['value']['value_options'][0]['value'];
            $insert_form->comportamento_adequado = $dados[0]['form_data'][1]['forms'][7]['value']['value_options'][0]['value'];
            $insert_form->nome_responsavel = $dados[0]['form_data'][1]['forms'][8]['value']['value_text'];
            $insert_form->hora_form = $dados[0]['form_data'][2]['forms'][0]['value']['value_text'];
            $insert_form->cliente = $dados[0]['extra_data']['order_data'][0]['customer_name'];
            $insert_form->token = $dados[0]['extra_data']['scenario_token'];
            $insert_form->save();
        }
        elseif ($dados[0]['form_data'][0]['forms'][0]['value']['value_options'][0]['value'] === 'NÃO---CLIENTE-NÃO-DESEJA-MEDIR-A-TEMPERATURA') {
            $insert_form= new Formulario();
            $insert_form->cliente_deseja_medir_temp = $dados[0]['form_data'][0]['forms'][0]['value']['value_options'][0]['value'];
            $insert_form->motivo_nao_afericao = $dados[0]['form_data'][1]['forms'][0]['value']['value_options'][0]['value'];
            $insert_form->caminhao_limpo = $dados[0]['form_data'][1]['forms'][1]['value']['value_options'][0]['value'];
            $insert_form->equipe_uniformizada = $dados[0]['form_data'][1]['forms'][2]['value']['value_options'][0]['value'];
            $insert_form->equipe_possui_equipa = $dados[0]['form_data'][1]['forms'][3]['value']['value_options'][0]['value'];
            $insert_form->comportamento_adequado = $dados[0]['form_data'][1]['forms'][4]['value']['value_options'][0]['value'];
            $insert_form->nome_responsavel = $dados[0]['form_data'][1]['forms'][5]['value']['value_text'];
            $insert_form->hora_form = $dados[0]['form_data'][2]['forms'][0]['value']['value_text'];
            $insert_form->cliente = $dados[0]['extra_data']['order_data'][0]['customer_name'];
            $insert_form->token = $dados[0]['extra_data']['scenario_token'];
            $insert_form->save();
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Payload inválido']);
            exit();
        }
       
        

        return response()->json([
            'response' => 'Dados recebidos com sucesso'
        ]);



    }


}