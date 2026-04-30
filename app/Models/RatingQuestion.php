<?php

namespace App\Models;

use App\Models\Traits\ModelScope;
use App\Models\Traits\ModelValidation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class RatingQuestion extends EloquentModel
{
    use HasFactory, SoftDeletes, ModelValidation, ModelScope;

    protected $table = 'rating_question';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'scale_min' => 'integer',
        'scale_max' => 'integer',
        'position_order' => 'integer',
    ];

    /**
     * Validation rules — mengikuti format ModelValidation trait.
     */
    const RULES = [
        'question' => ['required' => true, 'maxlength' => 255],
        'question_description' => ['required' => false, 'maxlength' => 500],
        'is_mandatory' => ['required' => false, 'type' => 'boolean'],
        'scale_min' => ['required' => true, 'type' => 'integer'],
        'scale_max' => ['required' => true, 'type' => 'integer'],
        'label_min' => ['required' => false, 'maxlength' => 100],
        'label_max' => ['required' => false, 'maxlength' => 100],
        'question_type' => ['required' => false, 'maxlength' => 50],
        'question_category' => ['required' => false, 'maxlength' => 100],
        'position_order' => ['required' => false, 'type' => 'integer'],
        'created_by' => ['required' => false, 'maxlength' => 150],
        'updated_by' => ['required' => false, 'maxlength' => 150],
    ];

    /**
     * Scope untuk pertanyaan aktif (belum diarsipkan).
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope untuk pertanyaan yang diarsipkan.
     * Harus menggunakan withTrashed() agar tidak terfilter oleh SoftDeletes global scope.
     */
    public function scopeArchived($query)
    {
        return $query->withTrashed()->whereNotNull('deleted_at');
    }

    /**
     * Scope untuk pertanyaan wajib.
     */
    public function scopeMandatory($query)
    {
        return $query->where('is_mandatory', true);
    }

    /**
     * Scope untuk pertanyaan opsional.
     */
    public function scopeOptional($query)
    {
        return $query->where('is_mandatory', false);
    }
}
