<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * USER (superclass)
 *
 * Maps to the `USER` table from the EERD:
 * USER(User_ID, Username, Password_Hash, Role)
 *
 * Total, Disjoint specialization -> exactly one of PATIENT or STAFF.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'User_ID';

    public $timestamps = true;

    protected $fillable = [
        'Username',
        'Password_Hash',
        'Role',
    ];

    protected $hidden = [
        'Password_Hash',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Laravel's auth system expects a "password" attribute name internally
     * for Auth::attempt() unless we tell it otherwise. We override the
     * column used for authentication via getAuthPassword().
     */
    public function getAuthPassword()
    {
        return $this->Password_Hash;
    }

    /**
     * PATIENT subclass (1-to-1, shares PK).
     */
    public function patient()
    {
        return $this->hasOne(Patient::class, 'Patient_ID', 'User_ID');
    }
   public function dentistProfile()
{
    // hasOneThrough(TargetModel, IntermediateModel, FirstKeyOnIntermediate, FirstKeyOnTarget, LocalKeyOnUser, LocalKeyOnIntermediate)
    return $this->hasOneThrough(
        Dentist::class,  // Target: DENTIST
        Staff::class,    // Intermediate: STAFF
        'Staff_ID',      // Foreign Key on STAFF (linking to USER)
        'Staff_ID',      // Foreign Key on DENTIST (linking to STAFF)
        'User_ID',       // Local Key on USER
        'Staff_ID'       // Local Key on STAFF
    );
}
    /**
     * STAFF subclass (1-to-1, shares PK).
     */
    public function staff()
    {
        return $this->hasOne(Staff::class, 'Staff_ID', 'User_ID');
    }

    public function isPatient(): bool
    {
        return $this->Role === 'Patient';
    }

    public function isStaff(): bool
    {
        return $this->Role === 'Staff';
    }

    public function isDentist(): bool
    {
        return $this->isStaff() && $this->staff && $this->staff->dentist;
    }

    public function isAdminStaff(): bool
    {
        return $this->isStaff() && $this->staff && $this->staff->adminStaff;
    }

    /**
     * Convenience accessor for full name regardless of role.
     */
    public function getFullNameAttribute(): string
    {
        if ($this->isPatient() && $this->patient) {
            return "{$this->patient->First_Name} {$this->patient->Last_Name}";
        }

        if ($this->isStaff() && $this->staff) {
            return "{$this->staff->First_Name} {$this->staff->Last_Name}";
        }

        return $this->Username;
    }
}
