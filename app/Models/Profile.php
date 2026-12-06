<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['name', 'faculty', 'location', 'about', 'instagram', 'contact', 'photo'];

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/placeholder.svg');
    }

    public function getContactHandleAttribute(): string
    {
        return ltrim((string) $this->contact, '@');
    }

    public function getInstagramHandleAttribute(): string
    {
        return ltrim((string) $this->instagram, '@');
    }
}
