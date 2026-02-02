<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear categorías si no existen
        $categories = [
            ['name' => 'ISO', 'slug' => 'iso', 'description' => 'Normas ISO y certificaciones internacionales'],
            ['name' => 'Seguridad', 'slug' => 'seguridad', 'description' => 'Documentos de seguridad e información'],
            ['name' => 'Técnica', 'slug' => 'tecnica', 'description' => 'Documentos técnicos y especificaciones'],
            ['name' => 'Legal', 'slug' => 'legal', 'description' => 'Documentos legales y normativas'],
        ];

        $createdCategories = [];
        foreach ($categories as $category) {
            $createdCategories[] = DocumentCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        // Crear documentos
        $documents = [
            ['name' => 'ISO 27001', 'description' => 'Norma de seguridad de la información', 'category_id' => $createdCategories[0]->id, 'price' => 49.99, 'version' => '2022'],
            ['name' => 'ISO 9001', 'description' => 'Norma de gestión de calidad', 'category_id' => $createdCategories[0]->id, 'price' => 39.99, 'version' => '2015'],
            ['name' => 'ISO 14001', 'description' => 'Norma de gestión ambiental', 'category_id' => $createdCategories[0]->id, 'price' => 39.99, 'version' => '2015'],
            ['name' => 'GDPR Compliance', 'description' => 'Guía de cumplimiento del GDPR', 'category_id' => $createdCategories[1]->id, 'price' => 59.99, 'version' => '1.0'],
            ['name' => 'Data Security Guide', 'description' => 'Guía completa de seguridad de datos', 'category_id' => $createdCategories[1]->id, 'price' => 49.99, 'version' => '2.1'],
            ['name' => 'Especificaciones Técnicas', 'description' => 'Especificaciones técnicas del sistema', 'category_id' => $createdCategories[2]->id, 'price' => 29.99, 'version' => '3.0'],
            ['name' => 'Manual API', 'description' => 'Manual completo de API', 'category_id' => $createdCategories[2]->id, 'price' => 39.99, 'version' => '2.5'],
            ['name' => 'Términos Legales', 'description' => 'Plantilla de términos y condiciones', 'category_id' => $createdCategories[3]->id, 'price' => 19.99, 'version' => '1.2'],
        ];

        foreach ($documents as $document) {
            Document::firstOrCreate(
                ['name' => $document['name']],
                $document
            );
        }
    }
}
