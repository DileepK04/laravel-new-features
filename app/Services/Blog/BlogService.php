<?php

namespace App\Services\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogService implements BlogServiceInterface
{
    protected $blog;

    public function __construct(Blog $blog)
    {
        $this->blog = $blog;
    }

    // Get all blogs
    public function all()
    {
        return $this->blog->latest()->get();
    }

    // Find single blog
    public function find($id)
    {
        return $this->blog->findOrFail($id);
    }

    // Store new blog
    public function store(array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('blogs', 'public');
        }
        $data['slug'] = Str::slug($data['title']);

        return $this->blog->create($data);
    }

    // Update existing blog
    public function update($id, array $data)
    {
        $blog = $this->find($id);

        if (isset($data['image'])) {
            if ($blog->image) Storage::delete('public/' . $blog->image);
            $blog->image = $data['image']->store('blogs', 'public');
        }

        $blog->fill($data);
        $blog->save();

        return $blog;
    }

    // Toggle active/inactive
    public function toggleStatus($id)
    {
        $blog = $this->find($id);
        $blog->status = !$blog->status;
        $blog->save();
        return $blog->status;
    }

    // Delete blog
    public function delete($id)
    {
        $blog = $this->find($id);
        if ($blog->image) Storage::delete('public/' . $blog->image);
        $blog->delete();
        return true;
    }
}
