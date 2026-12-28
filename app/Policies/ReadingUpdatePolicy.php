<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\ReadingUpdate;
use App\Models\User;

class ReadingUpdatePolicy
{
    public function viewAny(User $user, Book $book): bool
    {
        return $user->can('view', $book);
    }

    public function create(User $user, Book $book): bool
    {
        return $user->can('update', $book);
    }

    public function view(User $user, ReadingUpdate $readingUpdate): bool
    {
        return $user->can('view', $readingUpdate->book);
    }

    public function update(User $user, ReadingUpdate $readingUpdate): bool
    {
        return $this->view($user, $readingUpdate);
    }

    public function delete(User $user, ReadingUpdate $readingUpdate): bool
    {
        return $this->view($user, $readingUpdate);
    }
}
