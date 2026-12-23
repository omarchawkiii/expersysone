<form id="contact-form" class="card form" method="post" action="{{ route('contact.store') }}">
    @csrf
    @if (session('contact_sent'))
        <p class="notice ok" role="status">{{ session('contact_sent') }}</p>
    @endif
    @if ($errors->contact->any())
        <div class="notice error" role="alert">@foreach ($errors->contact->all() as $error)<p>{{ $error }}</p>@endforeach</div>
    @endif
    <label class="full">Request type
        <select name="type" required>
            <option value="">Choose Request Type</option>
            @foreach (\App\Models\ContactMessage::TYPES as $type)
                <option @selected(old('type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </label>
    <label>Name<input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
    <label class="full"><span>Phone <small>(optional)</small></span><input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"></label>
    <label class="full">Message<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
    <div class="trap" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
    <button class="btn full" type="submit">Send message <span aria-hidden="true">→</span></button>
</form>
