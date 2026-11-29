@props(['action', 'method' => 'POST', 'files' => false])
<form action="{{ $action }}" method="POST" @if($files) enctype="multipart/form-data" @endif {{ $attributes }}>@csrf @if(strtoupper($method) !== 'POST') @method($method) @endif {{ $slot }}</form>
