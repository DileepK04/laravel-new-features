<?php

namespace App\Services\Blog;

interface BlogServiceInterface
{
    public function all();
    public function store(array $validated);
    public function find($id);
    public function update($id, array $data);
    public function toggleStatus($id);
    public function delete($id);
}
