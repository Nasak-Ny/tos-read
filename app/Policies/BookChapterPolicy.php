<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\BookChapter;
use App\Models\User;

class BookChapterPolicy
{
    public function viewAny(User $user, Book $book): bool
    {
        return $user->can('view', $book);
    }

    public function create(User $user, Book $book): bool
    {
        return $user->can('update', $book);
    }

    public function view(User $user, BookChapter $bookChapter): bool
    {
        return $user->can('view', $bookChapter->book);
    }

    public function update(User $user, BookChapter $bookChapter): bool
    {
        return $this->view($user, $bookChapter);
    }

    public function delete(User $user, BookChapter $bookChapter): bool
    {
        return $this->view($user, $bookChapter);
    }
}
