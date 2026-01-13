
<title>{{ $title }}</title>

@isset($description)
<meta name="description" content="{{ $description }}">
@endisset

{{ $slot }}
