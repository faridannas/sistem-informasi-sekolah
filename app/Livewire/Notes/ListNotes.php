<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Livewire\Component;

class ListNotes extends Component
{  

 
    public function render()
    {
        $date =  Notes::all();
        return view('livewire.notes.list-notes', ['date' => $date,]);
    }
}
