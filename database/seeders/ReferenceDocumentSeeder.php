<?php

namespace Database\Seeders;

use App\Models\ReferenceDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ReferenceDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/reference_documents.json'));
        $documents = json_decode($json, true);

        foreach ($documents as $document) {
            ReferenceDocument::updateOrCreate(
                ['id' => $document['id']],
                [
                    'title' => $document['title'],
                    'file_path' => $document['file_path'],
                    'sort_order' => $document['sort_order'],
                ]
            );
        }
    }
}
