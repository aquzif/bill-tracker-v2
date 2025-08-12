<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $fillable = [
        'user_id',
        'account_id',
        'category_id',
        'amount',
        'comment',
        'attachments',
        'type',
        'account_to_id',
        'date'
    ];


    protected $casts = [
        'attachments' => 'array',
        'date' => 'datetime',
    ];

    public function category() {
        return $this->belongsTo(Category::class)->first();
    }

    public function user() {
        return $this->belongsTo(User::class)->first();
    }

    public function account() {
        return $this->belongsTo(Account::class)->first();
    }

    public function accountTo() {
        return $this->belongsTo(Account::class, 'account_to_id')->first();
    }

    protected static function booted()
    {
        static::created(function ($entry) {
            if($entry->type == 'expense')
                $entry->amount = abs($entry->amount)*-1;
            else
                $entry->amount = abs($entry->amount);

            $account = $entry->account();

            $account->amount += $entry->amount;
            $account->save();


        });

        static::updated(function ($entry) {

        });

        static::deleting(function ($entry) {

        });
    }
}
