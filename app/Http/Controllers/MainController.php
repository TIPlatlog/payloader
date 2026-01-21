<?php

namespace App\Http\Controllers;
use App\Models\Rota;
use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Item;
use App\Models\Payload;
use App\Models\Formulario;
use App\Models\FormPayloads;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Cache;

class MainController extends Controller
{
    public function storePod(Request $json)
    {      
        $idErro=0;
        try{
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
            $valResponsavel = data_get($data, 'custom_fields.0.value');
            $insert->responsavel_receb = $valResponsavel ?: 'Fechado pela Torre';

            $valDocumento = data_get($data, 'custom_fields.1.value');
            $insert->documento = $valDocumento ?: '0000';

            $insert->codigo_rota=$data['route_code'];
            $insert->identificador=$data['planned_date'].$data['route_id'].$data['trip_number'].$data['address_code'];
            $insert->save();

            //inseert tabela clientecus
            $codigo=Cliente::where($data['address_code']);
            if (!$codigo) {
            $insertCliente = new Cliente2();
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
	//insert json pod
    $insertPayload = new Payload();
    $insertPayload->json_data=json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
    $insertPayload->loja=$data['address_name'];
    $insertPayload->save();
    Log::info('Json processado corretamente para o payload de ID: '. $insertPayload->id);
     return response()->json(['message'=>'JSON Rcebido,'],200);
    }catch( Exception $e){
       $idErro= Cache::increment('contador erros pod');
        Log::error("Erro ao processar o Payload".$e->getMessage()."com o ID: ".$idErro);
        return response()->json(['message falha ao receber o json, verificar logs, ID do erro'.$idErro]);
    }
       

  }










    public function form(Request $json)
{
    $dados = $json->all();

    // Use data_get to access the value safely. It returns null if the path doesn't exist.
    $respostaMedicao = data_get($dados, '0.form_data.0.forms.0.value.value_options.0.value');

    if (!$respostaMedicao) {
        return response()->json(['status' => 'error', 'message' => 'Payload inválido. A resposta sobre a medição não foi encontrada.'], 400);
    }
    
    $insert_form = new Formulario();
    $insert_form->cliente_deseja_medir_temp = $respostaMedicao;
    $insert_form->cliente = data_get($dados, '0.extra_data.address_name');
    $insert_form->token = data_get($dados, '0.extra_data.scenario_token');

    // Section with temperature and other checks (form_data[1])
    $formData = data_get($dados, '0.form_data.1.forms');

    // Section with the delivery start time (form_data[2])
    $formTime = data_get($dados, '0.form_data.2.forms');
    
    if ($respostaMedicao === 'SIM---CLIENTE-IRÁ-MEDIR-A-TEMPERATURA') {
        // Correct indexes for the "SIM" payload based on your JSON
        $insert_form->temp_cong = data_get($formData, '0.value.value_options.0.value');
        $insert_form->temp_resfr = data_get($formData, '1.value.value_options.0.value');
        $insert_form->temp_bau_cong = data_get($formData, '2.value.value_options.0.value');
        $insert_form->temp_bau_resfr = data_get($formData, '3.value.value_options.0.value');
        $insert_form->caminhao_limpo = data_get($formData, '4.value.value_options.0.value');
        $insert_form->equipe_uniformizada = data_get($formData, '5.value.value_options.0.value');
        $insert_form->equipe_possui_equipa = data_get($formData, '6.value.value_options.0.value');
        $insert_form->comportamento_adequado = data_get($formData, '7.value.value_options.0.value');
        $insert_form->nome_responsavel = data_get($formData, '8.value.value_text');
        $insert_form->hora_form = data_get($formTime, '0.value.value_text');

    } elseif ($respostaMedicao === 'NÃO---CLIENTE-NÃO-DESEJA-MEDIR-A-TEMPERATURA') {
        // This block is for when you receive a "NÃO" response.
        // You'll need to adjust the indexes based on that specific JSON structure.
        // For example:
        $insert_form->motivo_nao_afericao = data_get($formData, '0.value.value_options.0.value');
        $insert_form->caminhao_limpo = data_get($formData, '1.value.value_options.0.value');
        $insert_form->equipe_uniformizada = data_get($formData, '5.value.value_options.0.value');
        $insert_form->equipe_possui_equipa = data_get($formData, '6.value.value_options.0.value');
        $insert_form->comportamento_adequado = data_get($formData, '7.value.value_options.0.value');
        $insert_form->nome_responsavel = data_get($formData, '8.value.value_text');
        $insert_form->hora_form = data_get($formTime, '0.value.value_text');

        return response()->json(['status' => 'success', 'message' =>data_get($formTime, '0.value.value_text'),'resposta formulario'=>$respostaMedicao]);

        // ... and so on for the other fields...
        
    } else {
        // If the string is neither "SIM" nor "NÃO", the payload is invalid.
        return response()->json(['status' => 'error', 'message' => 'Valor inesperado para a resposta de medição: ' . $respostaMedicao], 400);
    }
    
    $insert_form->save();

    $insertFormPayload = new FormPayloads;
    $insertFormPayload->json_data=json_encode($dados,JSON_PRETTY_PRINT); 
    $insertFormPayload->loja=$dados[0]['extra_data']['order_data'][0]['customer_name'];
    $insertFormPayload->save();
    

    return response()->json(['response' => 'Dados do formulário recebidos com sucesso']);
}


    public function getForm($id)
    {
        $form = Formulario::find($id);

        if (!$form) {
            return response()->json(['status' => 'error', 'message' => 'Formulário não encontrado.'], 404);
        }

        return response()->json($form);
    }

    public function getFormPayloads($loja, $date)
    {
        $formPayloads = FormPayloads::where('loja', $loja)
                                    ->whereDate('data_de_insercao', $date)
                                    ->get();

        if ($formPayloads->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Nenhum payload encontrado para o cliente e data especificados.'], 404);
        }

        return response()->json($formPayloads->json_data);
    }



    public function debug(Request $request)
    {
        $data = $request->all();
        $hora_form=$data['0']['form_data']['2']['forms']['0']['value']['value_text'];
        return response()->json(['hora_form' => $hora_form]);

        

    }
}