<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;

class GenrePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user, ?Genre $genre = null): bool
    {
        return $genre === null || $genre->user_id === $user->id;
    }

    public function view(User $user, Genre $genre): bool
    {
        return $genre->isDefault() || $genre->user_id === $user->id;
    }

    public function assign(User $user, Genre $genre, Book $book): bool
    {
        return $this->view($user, $genre) && $user->can('update', $book);
    }

    public function update(User $user, Genre $genre): bool
    {
        return $genre->user_id === $user->id;
    }

    public function delete(User $user, Genre $genre): bool
    {
        return $genre->user_id === $user->id;
    }
}
