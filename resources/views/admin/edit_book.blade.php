<!DOCTYPE html>
<html>
<head>
  @include('admin.css')
  <style>
    body { background: var(--bs-light, #f4f7fe); }
    .wrap { max-width: 860px; margin: 2rem auto; padding: 0 1rem; }
    .card { background: #fff; border: 0.5px solid #e0e0e0; border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
    .card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #f0f0f0; }
    .icon-wrap { width: 44px; height: 44px; border-radius: 10px; background: #e8f0fd; display: flex; align-items: center; justify-content: center; }
    .icon-wrap i { font-size: 22px; color: #4e73df; }
    .section-label { font-size: 12px; font-weight: 600; color: #aaa; text-transform: uppercase; letter-spacing: 0.05em; margin: 1.75rem 0 1rem; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
    .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
    .field { display: flex; flex-direction: column; gap: 6px; }
    .field label { font-size: 13px; font-weight: 600; color: #555; display: flex; align-items: center; gap: 6px; }
    .field input, .field select, .field textarea { font-size: 14px; padding: 10px 12px; border: 1px solid #ddd; border-radius: 10px; background: #f9fbff; color: #333; transition: 0.2s; width: 100%; }
    .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: #4e73df; box-shadow: 0 0 0 3px rgba(78,115,223,0.1); background: #fff; }
    .field textarea { resize: vertical; min-height: 100px; line-height: 1.6; }
    .img-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .img-block { border: 1px solid #eee; border-radius: 12px; padding: 1rem; background: #f9fbff; }
    .img-block .img-label { font-size: 12px; color: #888; margin-bottom: 8px; font-weight: 600; }
    .img-preview { width: 64px; height: 64px; border-radius: 50%; border: 1px solid #eee; object-fit: cover; margin-bottom: 10px; }
    .footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #f0f0f0; }
    .btn-cancel { padding: 10px 20px; font-size: 14px; border-radius: 10px; border: 1px solid #ddd; background: transparent; color: #888; cursor: pointer; }
    .btn-cancel:hover { background: #f5f5f5; }
    .btn-save { padding: 10px 24px; font-size: 14px; font-weight: 600; border-radius: 10px; border: none; background: #4e73df; color: #fff; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .btn-save:hover { background: #2e59d9; }
    @media(max-width:580px) { .grid-2, .grid-3, .img-row { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  @include('admin.header')
  <div class="d-flex align-items-stretch">
    @include('admin.sidebar')

    <div class="page-content" style="flex:1">
      <div class="wrap">
        <div class="card">

          <div class="card-header">
            <div class="icon-wrap"><i class="ti ti-book-2"></i></div>
            <div>
              <h2 style="font-size:18px;font-weight:600;margin:0">Update book</h2>
              <p style="font-size:13px;color:#aaa;margin:2px 0 0">Edit book details and save your changes</p>
            </div>
          </div>

          <form action="{{ url('update_book', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <p style="font-size:12px;color:#bbb;margin-bottom:1.5rem">Fields marked <span style="color:#e53935">*</span> are required</p>

            <p class="section-label">Basic information</p>

            <div class="grid-2">
              <div class="field">
                <label>Book title <span style="color:#e53935">*</span></label>
                <input type="text" name="title" value="{{ $data->title }}" placeholder="Enter book title">
              </div>
              <div class="field">
                <label>Author name <span style="color:#e53935">*</span></label>
                <input type="text" name="author_name" value="{{ $data->author_name }}" placeholder="Enter author name">
              </div>
            </div>

            <div class="grid-3">
              <div class="field">
                <label>Price <span style="color:#e53935">*</span></label>
                <input type="text" name="price" value="{{ $data->price }}" placeholder="0.00">
              </div>
              <div class="field">
                <label>Quantity <span style="color:#e53935">*</span></label>
                <input type="number" name="quantity" value="{{ $data->quantity }}" placeholder="0">
              </div>
              <div class="field">
                <label>Category <span style="color:#e53935">*</span></label>
                <select name="category_id">
                  <option value="">Select category</option>
                  @foreach($category as $cat)
                    <option value="{{ $cat->id }}" {{ $data->category_id == $cat->id ? 'selected' : '' }}>
                      {{ $cat->cat_title }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="field" style="margin-bottom:1.25rem">
              <label>Description</label>
              <textarea name="description" placeholder="Write something about the book...">{{ $data->description }}</textarea>
            </div>

            <p class="section-label">Images</p>

            <div class="img-row">
              <div class="img-block">
                <p class="img-label">Book image</p>
                <img class="img-preview" src="{{ asset('book/' . $data->book_img) }}" alt="Book image">
                <div class="field">
                  <label style="font-size:12px">Replace image</label>
                  <input type="file" name="book_img" accept="image/*">
                </div>
              </div>
              <div class="img-block">
                <p class="img-label">Author image</p>
                <img class="img-preview" src="{{ asset('author/' . $data->author_img) }}" alt="Author image">
                <div class="field">
                  <label style="font-size:12px">Replace image</label>
                  <input type="file" name="author_img" accept="image/*">
                </div>
              </div>
            </div>

            <div class="footer">
              <button type="button" class="btn-cancel" onclick="window.history.back()">Cancel</button>
              <button type="submit" class="btn-save">💾 Save changes</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

  @include('admin.footer')
</body>
</html>