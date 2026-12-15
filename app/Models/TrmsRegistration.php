<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrmsRegistration extends Model
{
    use HasFactory;

    protected $table = 'trms_registrations';

    protected $fillable = [
        'registration_id',
        'full_name', 'academic_rank', 'qualification', 'email', 'mobile',
        'country', 'province', 'region', 'designation', 'department',
        'institution_category', 'institution_name', 'institution_ownership',
        'institution_country', 'institution_province', 'faculty',
        'proposed_title', 'revised_title', 'approved_title',
        'title_language', 'theme', 'subtheme', 'category',
        'number_of_authors', 'coauthor_names', 'coauthor_institutions',
        'keywords', 'rationale',
        'maqasid_din', 'maqasid_nafs', 'maqasid_aql', 'maqasid_nasl', 'maqasid_mal',
        'decl_accurate', 'decl_title', 'decl_acceptance', 'decl_revision', 'decl_consent',
        'review_status', 'assigned_reviewer_id',
        'committee_comments', 'message_to_researcher',
        'decision_date', 'approval_reference',
        'manuscript_status', 'manuscript_received_date',
        'interface_language', 'updated_by',
    ];

    protected $casts = [
        'maqasid_din' => 'boolean',
        'maqasid_nafs' => 'boolean',
        'maqasid_aql' => 'boolean',
        'maqasid_nasl' => 'boolean',
        'maqasid_mal' => 'boolean',
        'decl_accurate' => 'boolean',
        'decl_title' => 'boolean',
        'decl_acceptance' => 'boolean',
        'decl_revision' => 'boolean',
        'decl_consent' => 'boolean',
        'decision_date' => 'date',
        'manuscript_received_date' => 'date',
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_reviewer_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}