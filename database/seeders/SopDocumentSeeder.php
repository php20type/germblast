<?php

namespace Database\Seeders;

use App\Models\SopDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SopDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/sop_documents.json'));
        $documents = json_decode($json, true);

        foreach ($documents as $document) {
            SopDocument::updateOrCreate(
                ['id' => $document['id']],
                [
                    'sop_section_id' => $document['sop_section_id'],
                    'sop_number' => $document['sop_number'],
                    'name' => $document['name'],
                    'revision' => $document['revision'],
                    'revision_date' => $document['revision_date'],
                    'file_path' => $document['file_path'],
                    'sort_order' => $document['sort_order'],
                ]
            );
        }
    }
}
