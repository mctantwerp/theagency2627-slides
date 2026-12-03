@if($deck->label)
    <p class="slide-label">{{ $deck->label }}</p>
@endif
<h2 class="slide-title">{{ $title }}<span class="slide-dot">.</span></h2>
<div class="slide-body">{!! $body !!}</div>
