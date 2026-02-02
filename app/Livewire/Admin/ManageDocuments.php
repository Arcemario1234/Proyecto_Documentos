<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

class ManageDocuments extends Component
{
    use WithFileUploads;

    public $documents;
    public $showForm = false;
    public $editingId = null;

    #[Validate('required|string|max:255')]
    public $name = '';

    #[Validate('required|string')]
    public $description = '';



    #[Validate('nullable|file|mimes:pdf,doc,docx')]
    public $file;

    #[Validate('nullable|string|max:255')]
    public $version = ''; 

    #[Validate('required|numeric|min:0.01')]
    public $price = '';

    public function mount()
    {
        $this->loadDocuments();
    }

    public function loadDocuments()
    {
        $this->documents = Document::all();
    }

    public function openForm()
    {
        $this->reset(['name', 'description', 'price', 'file', 'version', 'editingId']);
        $this->showForm = true;
    }

    public function closeForm()
    {
        $this->showForm = false;
        $this->reset(['name', 'description', 'price', 'file', 'version', 'editingId']);
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->editingId) {
            $document = Document::find($this->editingId);
            $data = [
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'version' => $validated['version'] ?? null,
            ];
            $document->update($data);
        } else {
            if (!$this->file) {
                $this->addError('file', 'El archivo es requerido para nuevos documentos.');
                return;
            }

            $filePath = $this->file->store('documents/' . now()->format('Y/m'), 'public');
            Document::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'version' => $validated['version'] ?? null,
                'file_path' => $filePath,
                'original_filename' => $this->file->getClientOriginalName(),
            ]);
        }

        $this->loadDocuments();
        $this->closeForm();
    }

    public function edit($id)
    {
        $document = Document::find($id);
        $this->editingId = $id;
        $this->name = $document->name;
        $this->description = $document->description;
        $this->price = $document->price;
        $this->version = $document->version;
        $this->showForm = true;     
    }

    public function delete($id)
    {
        Document::find($id)->delete();
        $this->loadDocuments();
    }

    public function render()
    {
        return view('livewire.admin.manage-documents');
    }
}
