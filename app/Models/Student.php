<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'grades',
    ];

    /**
     * Cast grades to array so we can treat it like one in PHP.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'grades' => 'array',
    ];

    /**
     * Hide the grades attribute when the model is serialized to JSON.
     * This demonstrates information hiding at the model layer.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'grades',
    ];

    /**
     * Add a numeric grade to the student.
     *
     * @param float|int $grade
     * @return void
     *
     * @throws \InvalidArgumentException
     */
    public function addGrade($grade): void
    {
        if (!is_numeric($grade) || $grade < 0 || $grade > 100) {
            throw new \InvalidArgumentException('Grade must be a number between 0 and 100');
        }

        $grades = $this->grades ?? [];
        $grades[] = (float)$grade;
        $this->grades = $grades;
    }

    /**
     * Calculate the average of the stored grades.
     *
     * @return float
     */
    public function average(): float
    {
        $grades = $this->grades ?? [];

        if (count($grades) === 0) {
            return 0.0;
        }

        return array_sum($grades) / count($grades);
    }

    /**
     * Get a copy of the grades array (read-only).
     *
     * @return array
     */
    public function getGrades(): array
    {
        return $this->grades ? array_values($this->grades) : [];
    }
}
