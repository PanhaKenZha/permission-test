<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = "announcements";

    protected $fillable = ['pengumuman', 'divisi_id'];

    /**
     * Match IDs stored in the legacy comma-separated divisi_id column.
     */
    public function scopeForDivisions($query, array $divisionIds)
    {
        return $query->where(function ($query) use ($divisionIds) {
            foreach ($divisionIds as $divisionId) {
                $divisionId = (string) (int) $divisionId;

                $query->orWhere('divisi_id', $divisionId)
                    ->orWhere('divisi_id', 'like', $divisionId . ',%')
                    ->orWhere('divisi_id', 'like', '%,' . $divisionId . ',%')
                    ->orWhere('divisi_id', 'like', '%,' . $divisionId);
            }
        });
    }
}
