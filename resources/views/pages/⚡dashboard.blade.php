<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new
#[Layout('layouts.empty')]
class extends Component
{
  public $user;

  public function mount()
  {
    $this->user = auth()->user();
  }

  public function logout()
  {
    Auth::logout();
    return $this->RedirectRoute('home');
  }
};
?>

<x-ui.card class="max-w-2xl shadow-xl w-2xl">@assets
  <x-ui.card-header>
    <x-ui.card-title>Dashboard</x-ui.card-title>
    <x-ui.card-description>Bienvenido <strong>{{ $user->name }}</strong></x-ui.card-description>
  </x-ui.card-header>

  <x-ui.card-content class="space-y-3">
    @if ($user->avatar)
      <div class="flex items-center justify-center">
        <img src="{{ $user->avatar }}" alt="Avatar" class="w-24 h-24 rounded-full">
      </div>
    @endif
    @if ($user->external_id)
      <p class="text-xl font-bold text-center">{{ $user->external_id }}</p>
    @endif
    <p>Aquí podrás ver un resumen de tus actividades, estadísticas y más.</p>
    <p>¡Explora las diferentes secciones para aprovechar al máximo Blat!</p>
    <x-ui.button wire:click='logout' variant="destructive">Logout</x-ui.button>
  </x-ui.card-content>
</x-ui.card>