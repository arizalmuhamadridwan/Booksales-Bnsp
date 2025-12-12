<?php

namespace App\Filament\Admin\Pages;

use App\Models\Message;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class Chat extends Page
{
    use WithPagination;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Chat';
    protected static ?string $title = 'Chat';
    protected static string $view = 'filament.admin.pages.chat';

    public $messageText = '';

    #[On('messageSent')]
    public function refreshMessages()
    {
        $this->resetPage();
    }

    public function sendMessage()
    {
        if (trim($this->messageText) === '') {
            return;
        }

        Message::create([
            'user_id' => Auth::id(),
            'message' => $this->messageText,
            'is_admin' => Auth::user()->hasRole('admin') ?? false,
        ]);

        $this->reset('messageText');
        $this->dispatch('messageSent');
    }

    public function getMessagesProperty()
    {
        return Message::with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse();
    }
}
