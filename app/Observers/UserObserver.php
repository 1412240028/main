<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    public function created(User $user): void
    {
        ActivityLog::log(
            'USER_CREATE',
            "Pengguna baru '{$user->name}' ({$user->email}) dibuat dengan peran {$user->role}.",
            $user->id
        );
    }

    public function updated(User $user): void
    {
        if ($user->isDirty('role')) {
            ActivityLog::log(
                'USER_ROLE_CHANGE',
                "Peran pengguna '{$user->name}' diubah menjadi {$user->role}."
            );
        }
    }

    public function deleting(User $user): void
    {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
    }

    public function deleted(User $user): void
    {
        ActivityLog::log(
            'USER_DELETE',
            "Akun pengguna '{$user->name}' ({$user->email}) dihapus."
        );
    }
}
