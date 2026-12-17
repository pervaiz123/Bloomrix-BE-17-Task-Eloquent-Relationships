<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'designation_id',
        'date_of_joining',
        'employment_type',
        'salary',
        'status',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'date_of_joining' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(
            fn() => trim($this->first_name . ' ' . $this->last_name)
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn(string $value) => strtolower(trim($value))
        );
    }

    protected static function booted(): void
    {
        static::creating(function (Employee $employee): void {
            if (blank($employee->employee_code)) {
                do {
                    $code = 'EMP-' . strtoupper(Str::random(10));
                } while (
                    static::withTrashed()
                        ->where('employee_code', $code)
                        ->exists()
                );

                $employee->employee_code = $code;
            }
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)
            ->withPivot([
                'assigned_date',
                'project_role',
                'assignment_status',
            ]);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (filled($search)) {
            $query->where(function (Builder $query) use ($search) {
                $query->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('department', function (Builder $query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('designation', function (Builder $query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }
}
