<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = ['name', 'muscle_group', 'equipment', 'difficulty', 'video_url', 'video_file', 'description', 'steps', 'tips'];

    public function getMuscleLabelAttribute(): string
    {
        return config('gym.muscle_groups')[$this->muscle_group] ?? $this->muscle_group;
    }

    public function getDifficultyLabelAttribute(): string
    {
        return config('gym.difficulty')[$this->difficulty] ?? $this->difficulty;
    }

    public function getStepsListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->steps))));
    }

    /** file | embed | null */
    public function getVideoKindAttribute(): ?string
    {
        if ($this->video_file) {
            return 'file';
        }
        if (! $this->video_url) {
            return null;
        }

        return preg_match('~\.(mp4|webm|ogg|mov)(\?.*)?$~i', $this->video_url) ? 'file' : 'embed';
    }

    public function getVideoSrcAttribute(): ?string
    {
        if ($this->video_file) {
            return asset($this->video_file);
        }
        $u = $this->video_url;
        if (! $u) {
            return null;
        }
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([\w-]{11})~', $u, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1].'?rel=0&modestbranding=1';
        }

        return $u;
    }
}
