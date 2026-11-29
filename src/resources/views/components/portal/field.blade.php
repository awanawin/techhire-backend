@props(['name', 'label', 'value' => '', 'type' => 'text'])
<label class="block"><span class="portal-label">{{ $label }}</span><input name="{{ $name }}" id="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes->class(['portal-input']) }}>@error($name)<span class="text-sm text-semantic-danger">{{ $message }}</span>@enderror</label>
