<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TcraAuthenticationService;
use Exception;

class TcraSetupKeys extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tcra:setup-keys';

    /**
     * The console command description.
     */
    protected $description = 'Generate RSA key pair for TCRA integration';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Generating RSA key pair for TCRA integration...');

        try {
            $keys = TcraAuthenticationService::generateKeyPair();

            $privateKeyPath = storage_path('tcra/keys/fit_private_key.pem');
            $publicKeyPath  = storage_path('tcra/keys/fit_public_key.pem');

            $dir = dirname($privateKeyPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents($privateKeyPath, $keys['private_key']);
            file_put_contents($publicKeyPath, $keys['public_key']);

            chmod($privateKeyPath, 0600);
            chmod($publicKeyPath, 0644);

            $this->info('✅ Keys generated successfully!');
            $this->newLine();
            $this->line('📁 Private Key: ' . $privateKeyPath);
            $this->line('📁 Public Key: ' . $publicKeyPath);
            $this->newLine();
            $this->warn('⚠️  IMPORTANT:');
            $this->line('1. NEVER share your private key');
            $this->line('2. Send the PUBLIC key to TCRA');

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->error('Failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
