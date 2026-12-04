<?php

namespace App\Http\Livewire;

use App\Models\Student;
use App\Models\Complaint;
use Livewire\Component;

class ComplaintForm extends Component
{
    public $student_id;
    public $title;

    protected $rules = [
        'student_id' => 'required',
        'title'      => 'required'
    ];

    public function save()
    {
        $this->validate();

        Complaint::create([
            'student_id' => $this->student_id,
            'title'      => $this->title
        ]);

        $this->reset(['student_id', 'title']);
    }

    public function render()
    {
        return view('livewire.complaint-form', [
            'students' => Student::all()
        ]);
    }
}
