<?php

namespace App\Livewire;

use App\Mail\ContactEmail;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Symfony\Component\HttpKernel\Controller\ContainerControllerResolver;

class ShowContactPage extends Component
{
    public $name ='';
    public $email='';
    public $password='';
    public $message = '';

    protected $rules=[
        'name'=>'required',
        'email'=>'required|email',
        'message' => 'required',
    ];

    public function submit()
    {
        $this->validate();
        $mailData=[
            'subject'=>'You have received a contact email',
            'name'=>$this->name,
            'email'=>$this->email,
            'message'=>$this->message,

        ];
        Mail::to('admin@admin.com')->send(new ContactEmail($mailData));
        session()->flash('success','Thank for contacting us, we will get back to you soon.');
        $this->redirect('/contact');
    }

    public function render()
    {
        return view('livewire.show-contact-page');
    }
}
