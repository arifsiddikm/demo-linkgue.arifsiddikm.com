<?php
namespace App\Policies;

use App\Models\Link;
use App\Models\User;

class LinkPolicy {
    public function update(User $user, Link $link): bool {
        return $user->page && $user->page->id === $link->page_id;
    }
    public function delete(User $user, Link $link): bool {
        return $this->update($user, $link);
    }
}
