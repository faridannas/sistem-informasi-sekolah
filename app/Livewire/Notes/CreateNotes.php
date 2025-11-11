<?php

namespace App\Livewire\Notes;

use App\Models\Notes;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateNotes extends Component
{
    public $title;
    public $desc;
    public function save () {
      $this->validate( [
      'title' => 'required',
      'desc' => 'required'
      ], [
         'title.required' => 'Title harus di isi!',
         'desc.required' => 'Deskripsi harus di isi!',
      ]);

      Notes::create([
        'title' => $this->title,
        'desc' => $this->desc,
        'user_id' => Auth::user()->id 
      ]);

      session()->flash('succes', 'Sukses tambah note');
      $this->reset();
      return redirect()->route('notes.index');
    }
    public function render()
    {
        return view('livewire.notes.create-notes');
    }
}
