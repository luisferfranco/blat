<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

new
#[Layout('layouts.empty')]
class extends Component
{
  public $mensaje;

  public function mount()
  {
    $auth = Socialite::driver('google')->user();

    $email = $auth->email;
    info ("Checando: $email");


    if (str_contains($email, '@fertinal.com')) {
      $user = User::where('email', $email)->first();
      info($user);

      if ($user) {
        $user->name         = $auth->name;
        $user->avatar       = $auth->avatar;
        $user->external_id  = $auth->id;
        $user->save();

        Auth::loginUsingId($user->id);
        $this->redirectRoute('dashboard');
        return;
      }

      $this->mensaje = "El correo $email no está registrado en este sistema. Por favor, contacta al administrador para obtener acceso.";
    } else {
      $this->mensaje = "No es posible autenticarse vía Google para usuarios que no pertenecen a la organización de Fertinal. Por favor, utiliza tu correo electrónico y tu password para iniciar sesión. En un momento serás redireccionado a la página de inicio de sesión.";

      $this->js("setTimeout(() => { Livewire.navigate('/'); }, 3000);");
    }
  }
};
?>

<x-ui.card class="max-w-2xl shadow-xl w-2xl">
    <x-ui.card-header>
      <x-ui.card-title>Bienvenido a Blat</x-ui.card-title>
      <x-ui.card-description>Inicia sesión para continuar.</x-ui.card-description>
    </x-ui.card-header>

    <x-ui.card-content class="space-y-3">
      <p>{{ $mensaje }}</p>
    </x-ui.card-content>

</x-ui.card>