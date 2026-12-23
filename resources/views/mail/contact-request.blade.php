<div style="font-family: Arial, sans-serif; font-size: 14px; color: #111827; max-width: 640px">
    <h2 style="margin: 0 0 16px">{{ $contact->type }}</h2>
    <p style="margin: 4px 0"><strong>Name:</strong> {{ $contact->name }}</p>
    <p style="margin: 4px 0"><strong>Email:</strong> {{ $contact->email }}</p>
    <p style="margin: 4px 0"><strong>Phone:</strong> {{ $contact->phone ?: '—' }}</p>
    <p style="margin: 16px 0; padding: 12px 16px; background: #f3f4f6; border-radius: 8px">{!! nl2br(e($contact->message)) !!}</p>
    <p style="color: #6b7280; font-size: 12px">Sent from the contact form of expersysone.com.</p>
</div>
