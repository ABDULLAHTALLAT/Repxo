@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'required' => false, 'col' => 'col-md-6', 'hint' => null, 'placeholder' => null, 'rows' => 3])
@php $val = old($name, $value); $id = 'f_'.$name; @endphp
<div class="{{ $col }}">
    <label class="form-label fw-semibold" for="{{ $id }}">{{ $label }} @if($required)<span class="text-danger">*</span>@endif</label>
    @if($type === 'select')
        <select name="{{ $name }}" id="{{ $id }}" class="form-select @error($name) is-invalid @enderror" @required($required) {{ $attributes }}>
            @unless($required)<option value="">— اختر —</option>@endunless
            @foreach($options as $k => $v)
                <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $v }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" class="form-control @error($name) is-invalid @enderror" placeholder="{{ $placeholder }}" @required($required) {{ $attributes }}>{{ $val }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" value="{{ $val }}" class="form-control @error($name) is-invalid @enderror" placeholder="{{ $placeholder }}" @required($required) {{ $attributes }}>
    @endif
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
