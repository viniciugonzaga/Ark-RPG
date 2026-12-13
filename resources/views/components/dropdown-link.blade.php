{{-- Item do menu suspenso do perfil — paleta do Ark (texto claro, hover ciano) --}}
<a {{ $attributes->merge(['class' => 'ark-dropdown-link block w-full px-4 py-2 text-start text-sm leading-5 rounded-md focus:outline-none transition duration-150 ease-in-out']) }}>{{ $slot }}</a>
