<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PromotionRepositoryInterface
{
    public function getActivePromotions(): Collection;
}
