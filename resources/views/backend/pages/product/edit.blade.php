<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('product.update', $product->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5">Edit Product</h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Category -->

            <div class="col-md-6">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->full_path }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>


            <!-- Title -->

            <div class="col-md-6">
                <div class="form-group">

                    <label>Title</label>

                    <input type="text" class="form-control"
                        name="title"
                        value="{{ $product->title }}"
                        placeholder="Enter Title">

                </div>
            </div>

            <!-- Slug -->

            <!-- <div class="col-md-6">
                <div class="form-group">

                    <label>Slug</label>

                    <input type="text" class="form-control"
                        name="slug"
                        value="{{ $product->slug }}"
                        placeholder="Enter Slug">

                </div>
            </div> -->

            <!-- Description -->

            <div class="col-md-12">
                <div class="form-group">

                    <label>Description</label>

                    <textarea class="form-control tinymceText"
                        name="description"
                        rows="4">{!! $product->description !!}</textarea>

                </div>
            </div>

            <!-- Image -->

            <div class="col-md-4">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file" class="form-control"
                        name="image" accept="image/*">

                    @if ($product->image)
                        <img src="{{ asset($product->image) }}"
                            width="120" class="mt-2" alt="">
                    @endif

                </div>
            </div>

            <!-- Serial -->

            <div class="col-md-4">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text" class="form-control"
                        name="serial"
                        value="{{ $product->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <!-- Status -->

            <div class="col-md-4">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $product->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $product->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>
            </div>

            {{--
            <!-- Banner -->
            <div class="col-md-6">
                <label>Banner</label>
                <input type="file" class="form-control" name="banner">
            </div>

            <!-- Video -->
            <div class="col-md-6">
                <label>Video</label>
                <input type="file" class="form-control" name="video">
            </div>

            <!-- Additional Info 1 -->
            <div class="col-md-12">
                <label>Additional Info 1</label>
                <textarea class="form-control tinymceText"
                    name="additional_info_1">{!! $product->additional_info_1 !!}</textarea>
            </div>

            <!-- Additional Info 2 -->
            <div class="col-md-12">
                <label>Additional Info 2</label>
                <textarea class="form-control tinymceText"
                    name="additional_info_2">{!! $product->additional_info_2 !!}</textarea>
            </div>
            --}}

        </div>

    </div>

    <div class="modal-footer">

        <button type="submit" id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">
            Update
        </button>

    </div>

</form>