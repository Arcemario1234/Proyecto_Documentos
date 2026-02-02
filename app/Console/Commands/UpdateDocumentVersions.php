<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;

class UpdateDocumentVersions extends Command
{
    protected $signature = 'documents:update-versions';
    protected $description = 'Update document versions';

    public function handle()
    {
        $versions = ['2022', '2015', '2015', '1.0', '2.1', '3.0', '2.5', '1.2'];
        $docs = Document::all();
        
        foreach ($docs as $i => $doc) {
            $doc->version = $versions[$i] ?? '1.0';
            $doc->save();
        }
        
        $this->info('Versions updated successfully: ' . count($docs) . ' documents');
    }
}
