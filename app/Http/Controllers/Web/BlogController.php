<?php
namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Services\Blog\BlogServiceInterface;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private $blogService;

    public function __construct(BlogServiceInterface $blogService)
    {
        $this->blogService = $blogService;
    }

    // Index
    public function index()
    {
        $data = $this->blogService->all();
        return view('blogs.index', compact('data'));
    }

    // AJAX edit
    public function ajaxEdit($id)
    {
        $blog = $this->blogService->find($id);
        return response()->json($blog);
    }

    // AJAX update
    public function update(UpdateBlogRequest $request, $id)
    {
        $data = $request->validated();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('blogs','public');
        }

        $blog = $this->blogService->update($id, $data);

        return response()->json(['success'=>true, 'blog'=>$blog]);
    }

    // Toggle status
    public function toggleStatus($id)
    {
        $status = $this->blogService->toggleStatus($id);
        return response()->json(['success'=>true, 'status'=>$status]);
    }

    
    public function create()
    {
        return view('blogs.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
    
        $validated = $request->validated();
        $this->blogService->store($validated);
        return back();//redirect()->route('blogs.index');

    }
    // Delete
    public function destroy($id)
    {
        $this->blogService->delete($id);
        return response()->json(['success'=>true]);
    }
}