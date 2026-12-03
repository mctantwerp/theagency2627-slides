@if($faces !== [])
    <style>
        @foreach($faces as $family => $url)
            @font-face { font-family: '{{ $family }}'; src: url('{{ $url }}'); font-display: swap; }
        @endforeach
    </style>
@endif
