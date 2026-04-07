<!DOCTYPE html>
<html>
<head>
    <title>Blog Listing</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f4f4f4; }
        img { width: 80px; height: 60px; object-fit: cover; }
        .btn { padding: 6px 10px; border-radius: 4px; color: #fff; cursor: pointer; border: none; }
        .btn-edit { background: #007bff; }
        .btn-delete { background: #dc3545; }
        .btn-status { background: #28a745; }
        .inactive { background: #6c757d !important; }
        /* Modal */
        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index:1000;}
        .modal-content { background:#fff; margin:10% auto; padding:20px; width:500px; border-radius:8px; position:relative;}
        .close { position:absolute; top:10px; right:10px; font-size:20px; cursor:pointer;}
        .form-group { margin-bottom:15px; }
        input, textarea { width:100%; padding:8px; }
        .btn-update { background:green; color:#fff; padding:8px 15px; border:none; border-radius:4px; cursor:pointer;}
    </style>
</head>
<body>

<h2>Blog Listing</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Image</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="blog-tbody">
        @php use Illuminate\Support\Str; @endphp
        @foreach ($data as $key => $item)
        <tr id="row-{{ $item->id }}">
            <td>{{ $key + 1 }}</td>
            <td class="title">{{ $item->title }}</td>
            <td class="description">{{ Str::limit($item->description,50) }}</td>
            <td class="image">
                @if ($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}">
                @endif
            </td>
            <td>
                <button class="btn btn-status toggle-status {{ $item->status ? '' : 'inactive' }}" data-id="{{ $item->id }}">
                    {{ $item->status ? 'Active' : 'Inactive' }}
                </button>
            </td>
            <td>{{ $item->created_at->format('d M Y') }}</td>
            <td>
                <button class="btn btn-edit open-edit" data-id="{{ $item->id }}">Edit</button>
                <button class="btn btn-delete delete-btn" data-id="{{ $item->id }}">Delete</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Edit Blog</h3>
        <form id="editForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-blog-id">
            <div class="form-group">
                <label>Title</label>
                <input type="text" id="edit-title" name="title">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea id="edit-description" name="description"></textarea>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" id="edit-image" name="image">
                <div id="current-image"></div>
            </div>
            <button type="submit" class="btn-update">Update</button>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Modal
    const modal = document.getElementById('editModal');
    const closeModal = document.querySelector('.close');
    const form = document.getElementById('editForm');

    // Open modal & load data
    document.querySelectorAll('.open-edit').forEach(btn => {
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            fetch(`/blogs/${id}/ajax-edit`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('edit-blog-id').value = data.id;
                    document.getElementById('edit-title').value = data.title;
                    document.getElementById('edit-description').value = data.description;
                    document.getElementById('current-image').innerHTML = data.image ? `<img src="/storage/${data.image}" width="120">` : '';
                    modal.style.display = 'block';
                });
        });
    });

    closeModal.addEventListener('click', ()=> modal.style.display='none');

    // Update blog
    form.addEventListener('submit', function(e){
        e.preventDefault();
        const id = document.getElementById('edit-blog-id').value;
        const formData = new FormData(form);

        fetch(`/blogs/${id}`, {
            method:'POST', // Laravel PUT via _method
            headers:{ 'X-CSRF-TOKEN': token },
            body: formData
        })
        .then(res => res.json())
        .then(data=>{
            if(data.success){
                const row = document.getElementById(`row-${id}`);
                row.querySelector('.title').innerText = data.blog.title;
                row.querySelector('.description').innerText = data.blog.description;
                if(data.blog.image){
                    row.querySelector('.image').innerHTML = `<img src="/storage/${data.blog.image}">`;
                }
                modal.style.display = 'none';
            }
        });
    });

    // Toggle status
    document.querySelectorAll('.toggle-status').forEach(btn=>{
        btn.addEventListener('click', function(){
            const id = this.dataset.id;
            const button = this;
            fetch(`/blogs/${id}/toggle-status`,{
                method:'POST',
                headers:{'X-CSRF-TOKEN': token}
            })
            .then(res=>res.json())
            .then(data=>{
                button.innerText = data.status ? 'Active' : 'Inactive';
                button.classList.toggle('inactive', !data.status);
            });
        });
    });

    // Delete
    document.querySelectorAll('.delete-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            if(!confirm('Delete this blog?')) return;
            const id = this.dataset.id;
            fetch(`/blogs/${id}`,{
                method:'DELETE',
                headers:{'X-CSRF-TOKEN': token}
            })
            .then(res=>res.json())
            .then(data=>{
                if(data.success) document.getElementById(`row-${id}`).remove();
            });
        });
    });
});
</script>

</body>
</html>