<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PayloadResource\Pages;
use App\Models\Payload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;

class PayloadResource extends Resource
{
    protected static ?string $model = Payload::class;
    protected static ?string $navigationIcon = 'heroicon-o-cloud-upload';
    protected static ?string $modelLabel = 'Payload';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Textarea::make('json_data')
                ->label('Dados JSON')
                ->required()
                ->columnSpanFull()
                ->rows(10),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('loja')
                    ->sortable()
                    ->searchable()
                    ->toggleable()
                    ->limit(30),

                TextColumn::make('data_de_insercao')
                    ->label('Data de Inserção')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('loja')
                    ->label('Filtrar por Loja')
                    ->multiple()
                    ->searchable()
                    ->options(self::getLojasOptions()),

                Tables\Filters\Filter::make('data_de_insercao')
                    ->form([
                        DatePicker::make('data_inicial')->label('Data Inicial')->displayFormat('d/m/Y'),
                        DatePicker::make('data_final')->label('Data Final')->displayFormat('d/m/Y'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['data_inicial'], fn ($q, $date) => $q->where('data_de_insercao', '>=', $date))
                        ->when($data['data_final'], fn ($q, $date) => $q->where('data_de_insercao', '<=', $date))
                    )
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // AÇÃO PARA ENVIO INDIVIDUAL
                Action::make('send_to_api_individual')
                    ->label('Enviar para MYSGC')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->action(function (Payload $record) {
                        $apiToken = env('MYSGC_API_TOKEN');
                        if (!$apiToken) {
                            Notification::make()->title('Erro de Configuração')->body('O token da API não está configurado no arquivo .env.')->danger()->send();
                            return;
                        }

                        try {
                            $payloadData = json_decode($record->json_data, true);
                            if (json_last_error() !== JSON_ERROR_NONE) {
                                Notification::make()->title('Erro no Payload')->body("O JSON do registro ID {$record->id} é inválido.")->danger()->send();
                                Log::error("JSON inválido para o Payload ID {$record->id}: " . json_last_error_msg());
                                return;
                            }
                            
                            // CORREÇÃO: Usando o cabeçalho 'Token' como visto no Postman
                            $response = Http::withHeaders([
                                'Token' => $apiToken,
                            ])->post('https://mysgc3.esupri.com.br/drvix/getProvaEntrega', $payloadData);

                            if ($response->successful()) {
                                Notification::make()->title('Sucesso!')->body("Registro ID {$record->id} enviado para a API.")->success()->send();
                                Log::info("Enviado payload ID {$record->id} para a API. Resposta: " . $response->body());
                            } else {
                                Notification::make()->title('Falha no Envio')->body("Falha ao enviar registro ID {$record->id}. Verifique os logs.")->danger()->send();
                                Log::error("Falha ao enviar payload ID {$record->id}. Status: {$response->status()}. Resposta: " . $response->body());
                            }
                        } catch (\Exception $e) {
                            Notification::make()->title('Erro Crítico')->body("Ocorreu um erro inesperado ao enviar o registro ID {$record->id}.")->danger()->send();
                            Log::critical("Exceção crítica ao enviar payload ID {$record->id}: " . $e->getMessage());
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Excluir Selecionados')->requiresConfirmation(),
                // AÇÃO DE ENVIO EM MASSA
                BulkAction::make('send_to_api_bulk')
                    ->label('Enviar para MYSGC')
                    ->icon('heroicon-o-paper-airplane')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {
                        $successCount = 0;
                        $failureCount = 0;
                        $apiToken = env('MYSGC_API_TOKEN');

                        if (!$apiToken) {
                            Notification::make()->title('Erro de Configuração')->body('O token da API não está configurado no arquivo .env.')->danger()->send();
                            return;
                        }

                        foreach ($records as $record) {
                            try {
                                $payloadData = json_decode($record->json_data, true);
                                if (json_last_error() !== JSON_ERROR_NONE) {
                                    $failureCount++;
                                    Log::error("JSON inválido para o Payload ID {$record->id}: " . json_last_error_msg());
                                    continue;
                                }
                                
                                // CORREÇÃO: Usando o cabeçalho 'Token' como visto no Postman
                                $response = Http::withHeaders([
                                    'Token' => $apiToken,
                                ])->post('https://mysgc3.esupri.com.br/drvix/getProvaEntrega', $payloadData);

                                if ($response->successful()) {
                                    $successCount++;
                                    Log::info("Enviado payload ID {$record->id} para a API. Resposta: " . $response->body());
                                } else {
                                    $failureCount++;
                                    Log::error("Falha ao enviar payload ID {$record->id}. Status: {$response->status()}. Resposta: " . $response->body());
                                }
                            } catch (\Exception $e) {
                                $failureCount++;
                                Log::critical("Exceção crítica ao enviar payload ID {$record->id}: " . $e->getMessage());
                            }
                        }

                        if ($successCount > 0) {
                            Notification::make()->title('Envio Concluído')->body("{$successCount} de " . count($records) . " registros foram enviados com sucesso.")->success()->send();
                        }
                        if ($failureCount > 0) {
                            Notification::make()->title('Falha no Envio')->body("{$failureCount} de " . count($records) . " registros falharam. Verifique os logs.")->danger()->send();
                        }
                    })
            ])
            ->defaultSort('data_de_insercao', 'desc');
    }

    protected static function getLojasOptions(): array
    {
        return Payload::query()
            ->select('loja')
            ->distinct()
            ->orderBy('loja')
            ->pluck('loja', 'loja')
            ->toArray();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayloads::route('/'),
            'create' => Pages\CreatePayload::route('/create'),
            'edit' => Pages\EditPayload::route('/{record}/edit'),
        ];
    }
}

