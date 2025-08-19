<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Command\Command as CommandAlias;

class TestDiskFiles extends Command
{
    protected $signature = 'app:test-disk-files';
    protected $description = 'Testa a configuração do disco e lista os arquivos encontrados.';

    public function handle(): int
    {
        $diskName = 'external_files';
        $this->info("Iniciando teste para o disco: '{$diskName}'...");

        try {
            $disk = Storage::disk($diskName);
            $rootPath = $disk->path(''); // Pega o caminho raiz configurado
            $files = $disk->allFiles();
        } catch (\InvalidArgumentException $e) {
            $this->error("ERRO: O disco '{$diskName}' não está configurado em config/filesystems.php.");
            $this->warn($e->getMessage());
            return CommandAlias::FAILURE;
        }

        $this->line("---------------------------------------------------------");
        $this->comment("Caminho raiz que o Laravel está tentando ler:");
        $this->line($rootPath);
        $this->line("---------------------------------------------------------");

        if (empty($files)) {
            $this->warn("Nenhum arquivo foi encontrado neste disco.");
            $this->comment("Verifique se:");
            $this->comment("1. O caminho raiz acima está absolutamente correto.");
            $this->comment("2. A pasta não está vazia.");
            $this->comment("3. O usuário do servidor web (ex: www-data) tem permissão de LEITURA na pasta e nos arquivos.");
            return CommandAlias::SUCCESS;
        }

        $this->info(count($files) . " arquivo(s) encontrado(s):");
        foreach ($files as $file) {
            $this->line("- " . $file);
        }

        $this->info("\nTeste concluído com sucesso!");

        return CommandAlias::SUCCESS;
    }
}