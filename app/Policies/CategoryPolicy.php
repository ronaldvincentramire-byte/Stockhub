<?php
namespace App\Policies;
use App\Models\Category;
use App\Models\User;
class CategoryPolicy
{
    public function update(User $u, Category $c): bool { return !$c->user_id || $c->user_id === $u->id; }
    public function delete(User $u, Category $c): bool { return !$c->user_id || $c->user_id === $u->id; }
}