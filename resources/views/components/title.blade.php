@props(['text', 'as' => 'h2'])
<{{ $as }} {{ $attributes }}>{!! preg_replace('/\*(.+?)\*/u', '<em class="hl">$1</em>', e($text)) !!}</{{ $as }}>
