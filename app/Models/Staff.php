<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    // Staff_ID is the Primary Key
    protected $primaryKey = 'Staff_ID';

    // Must be false because it inherits the ID from the Users table
    public $incrementing = false; 

    // Ensure the ID is treated as an integer
    protected $keyType = 'int';

    protected $fillable = [
        'Staff_ID',
        'First_Name',
        'Last_Name',
        'Email',
        'Hire_Date',
        'Salary',
    ];

    protected $casts = [
        'Hire_Date' => 'date',
        'Salary'    => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'Staff_ID', 'User_ID');
    }

    public function dentist()
    {
        return $this->hasOne(Dentist::class, 'Staff_ID', 'Staff_ID');
    }

    public function adminStaff()
    {
        return $this->hasOne(AdministrativeStaff::class, 'Staff_ID', 'Staff_ID');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->First_Name} {$this->Last_Name}";
    }
}