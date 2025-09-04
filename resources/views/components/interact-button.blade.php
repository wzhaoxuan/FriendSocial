<button {{$attributes->merge(['type' => 'button', 'class'=>'text-lg hover:text-blue-500 hover:transform hover:scale-110 transition ease-in-out duration-150'])}}>
    {{$slot}}
</button>