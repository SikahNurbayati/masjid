<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
	use HasFactory;

	protected $fillable = [
		'full_name',
		'phone',
		'address',
		'category',
		'payment_method',
		'receipt_path',
	];
}


