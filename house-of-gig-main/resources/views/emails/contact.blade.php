<h2>New Contact Form Submission</h2>

@foreach($fields as $label => $value)
    <p><strong>{{ $label }}:</strong> {{ $value }}</p>
@endforeach
