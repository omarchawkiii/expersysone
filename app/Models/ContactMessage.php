<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'name', 'email', 'phone', 'message', 'sent_to', 'sent_at', 'read_at'])]
class ContactMessage extends Model
{
    public const TYPES = ['Sales Inquiry', 'Support Inquiry', 'Others'];

    /** Settings key holding the mailbox for each request type. */
    public const RECIPIENT_SETTINGS = [
        'Sales Inquiry' => 'mail_sales',
        'Support Inquiry' => 'mail_support',
        'Others' => 'mail_others',
    ];

    public function recipient(): ?string
    {
        return Setting::values()[self::RECIPIENT_SETTINGS[$this->type] ?? 'mail_others'] ?? null;
    }

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'sent_at' => 'datetime'];
    }
}
