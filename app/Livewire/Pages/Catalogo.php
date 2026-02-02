<?php

namespace App\Livewire\Pages;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Purchase;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class Catalogo extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search',];

    public function render()
    {
        $query = Document::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%');
        }


        $documents = $query->paginate(12);
        $userPurchases = auth()->user()->purchases()->pluck('document_id')->toArray();

        return view('pages.⚡-catalogo', [
            'documents' => $documents,
            'userPurchases' => $userPurchases,
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }
}
