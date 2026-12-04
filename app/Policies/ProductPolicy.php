<?php
namespace App\Policies;
use App\Models\Product;
use App\Models\User;
class ProductPolicy
{
    public function update(User $u, Product $p): bool { return !$p->user_id || $p->user_id === $u->id; }
    public function delete(User $u, Product $p): bool { return !$p->user_id || $p->user_id === $u->id; }
}