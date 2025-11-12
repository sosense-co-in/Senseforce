<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class CreatedByScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        $user = request()->user();
        // dd($user->hasAnyRole(['Admin','Manager']));
        if(!$user->hasRole('Admin')){
            $userIds = $user->employee->managees()->pluck('fk_user_id')->toArray();
            $userIds[]= $user->id;
            $builder->whereIn('created_by', $userIds);
        }
    }
}
