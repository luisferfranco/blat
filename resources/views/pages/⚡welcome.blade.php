<?php

use Livewire\Component;
use Livewire\Attributes\Layout;

new
#[Layout('layouts.empty')]
class extends Component
{
  public $email;
  public $password;
  public $remember = false;

  public function login()
  {
    // Si el email contiene "@fertinal.com.mx" se redirige a Google
    if (str_contains($this->email, '@fertinal.com.mx')) {
      info($this->email);
      return $this->RedirectRoute('auth.google');
    }

    $this->validate([
      'email' => 'required|email',
      'password' => 'required',
    ]);

    if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
      return redirect()->route('dashboard');
    } else {
      $this->addError('email', 'Credenciales inválidas. Por favor, inténtalo de nuevo.');
    }
  }
};
?>

<x-ui.card class="max-w-2xl shadow-xl w-2xl">
  <form wire:submit='login'>
    <x-ui.card-header>
      <x-ui.card-title>Bienvenido a Blat</x-ui.card-title>
      <x-ui.card-description>Inicia sesión para continuar.</x-ui.card-description>
    </x-ui.card-header>

    <x-ui.card-content class="space-y-3">
      <x-ui.label>Email</x-ui.label>
      <x-ui.input
        wire:model='email'
        type="email"
        placeholder="m@example.com"
        />
      <x-ui.label>Password</x-ui.label>
      <x-ui.input
        wire:model='password'
        type="password"
        placeholder="********"
        />
      <div class="flex items-center gap-1">
        <x-ui.checkbox id="remember" wire:model='remember' />
        <x-ui.label for="remember">Recordarme</x-ui.label>
      </div>

      <div class="flex items-center justify-between gap-2">
        <x-ui.button
          type="submit"
          class="flex-1"
          >
          Entrar
        </x-ui.button>

        <x-ui.button
          href="{{ route('auth.google') }}"
          variant="outline"
          class="flex-1"
          >
          Entrar con Google
        </x-ui.button>
      </div>
  </form>

  </x-ui-card-content>
</x-ui.card>