<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'category',
        'sinopsis',
        'image_path',
        'status',
        'average_rating',
        'reviews_count',
    ];

    /**
     * Relasi: Satu buku bisa memiliki banyak data peminjaman.
     */
    public function bookLoans(): HasMany
    {
        return $this->hasMany(BookLoan::class);
    }

    /**
     * Relasi: Satu buku bisa memiliki banyak data booking.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi: Satu buku bisa memiliki banyak ulasan.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}