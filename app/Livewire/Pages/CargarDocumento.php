<?php

namespace App\Livewire\Pages;

use App\Models\Document;
use App\Models\DocumentCategory;
use Livewire\Component;
use Livewire\WithFileUploads;

class CargarDocumento extends Component
{
    use WithFileUploads;

    public $name = '';
    public $description = '';
    public $price = '';
    public $version = '';
    public $document_file;
    public $categories = [];
    public $isLoading = false;
    public $successMessage = '';
    public $errorMessage = '';

    // Tipos MIME permitidos
    protected $allowedMimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'text/plain',
        'text/csv',
        'image/jpeg',
        'image/png',
    ];

    public function mount()
    {
        $this->categories = DocumentCategory::all();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'category_id' => 'required|exists:document_categories,id',
            'price' => 'required|numeric|min:0',
            'version' => 'nullable|string|max:100',
            'document_file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,png|max:102400', // Max 100MB
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('El nombre del documento es requerido'),
            'description.required' => __('La descripción es requerida'),
            'price.required' => __('El precio es requerido'),
            'price.numeric' => __('El precio debe ser un número'),
            'document_file.required' => __('Debe seleccionar un archivo'),
            'document_file.mimes' => __('El tipo de archivo no es soportado'),
            'document_file.max' => __('El archivo no debe superar 100MB'),
        ];
    }

    public function uploadDocument()
    {
        $this->validate();

        try {
            $this->isLoading = true;
            $this->successMessage = '';
            $this->errorMessage = '';

            // Obtener información del archivo
            $file = $this->document_file;
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            // Crear carpeta de documentos si no existe
            $storagePath = 'documents/' . date('Y/m');
            // Guardar en el disco público para que sea accesible vía asset('storage/...')
            $file->storeAs($storagePath, $originalName, 'public');

            // Guardar documento en BD
            Document::create([
                'name' => $this->name,
                'description' => $this->description,
                'price' => $this->price,
                'version' => $this->version,
                'file_path' => $storagePath . '/' . $originalName,
                'file_type' => $mimeType,
                'file_size' => $fileSize,
                'original_filename' => $originalName,
            ]);
            $this->reset(['name', 'description', 'category_id', 'price', 'version', 'document_file']);
            $this->successMessage = __('Documento cargado exitosamente');

        } catch (\Exception $e) {
            $this->errorMessage = __('Error al cargar el documento') . ': ' . $e->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }

    public function render()
    {
        return view('pages.⚡-cargar-documento');
    }
}
