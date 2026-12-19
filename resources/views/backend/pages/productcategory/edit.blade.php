<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('productcategory.update', $productcategory->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5">
            Edit Product Category
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>
                {{-- Title --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Title</label>

                        <input type="text"
                            class="form-control"
                            id="category_title"
                            name="title"
                            value="{{ old('title', $productcategory->title ?? '') }}"
                            placeholder="Enter Title">
                    </div>
                </div>
                {{-- Parent Category --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Parent Category</label>

                        <select class="form-control" name="parent_id" id="category_parent_id">
                            <option value="">Main Category</option>
                            @foreach ($allcategories as $category)
                                <option value="{{ $category->id }}" {{ old('parent_id', $productcategory->parent_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->full_path }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>



                {{-- Slug --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Slug</label>

                        <input type="text"
                            class="form-control"
                            id="category_slug"
                            name="slug"
                            value="{{ old('slug', $productcategory->slug ?? '') }}"
                            placeholder="Enter Slug"
                            readonly>
                    </div>
                </div>

            {{-- Short Description --}}
            <div class="col-md-12">
                <div class="form-group">

                    <label>Short Description</label>

                    <textarea name="short_description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter Short Description">{{ $productcategory->short_description }}</textarea>

                </div>
            </div>

            {{-- Image --}}
            <div class="col-md-6">
                <div class="form-group">

                    <label>Image <span>(H:585px, W:465px)</span></label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($productcategory->image)

                        <img src="{{ asset($productcategory->image) }}"
                            width="120"
                            height="80"
                            style="object-fit:cover"
                            class="mt-2"
                            alt="">

                    @endif

                </div>
            </div>

            {{-- Serial --}}
            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $productcategory->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            {{-- Status --}}
            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $productcategory->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $productcategory->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>
            </div>


            {{-- Commented Fields --}}

            {{--
            <div class="col-md-12">
                <label>Add Info 1</label>
                <textarea name="add_info_1"
                    class="form-control">{{ $productcategory->add_info_1 }}</textarea>
            </div>

            <div class="col-md-12">
                <label>Add Info 2</label>
                <textarea name="add_info_2"
                    class="form-control">{{ $productcategory->add_info_2 }}</textarea>
            </div>

            <div class="col-md-12">
                <label>Description</label>
                <textarea name="description"
                    class="form-control tinymceText">{!! $productcategory->description !!}</textarea>
            </div>

            <div class="col-md-6">
                <label>Have Product</label>
                <select name="have_product" class="form-control">
                    <option value="1"
                        {{ $productcategory->have_product == 1 ? 'selected' : '' }}>
                        Yes
                    </option>
                    <option value="0"
                        {{ $productcategory->have_product == 0 ? 'selected' : '' }}>
                        No
                    </option>
                </select>
            </div>

            <div class="col-md-6">
                <label>Video</label>
                <input type="file"
                    name="video"
                    class="form-control">
            </div>
            --}}

        </div>

    </div>

    <div class="modal-footer">

        <button type="submit"
            id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">

            Update

        </button>

    </div>

</form>


<script>
    $data = $request->except(['image', 'slug']);

$data['parent_id'] = $request->parent_id ?: null;

// Image upload logic...

$productcategory->update($data);

$productcategory->refresh();

$productcategory->slug = $this->makeCategorySlug($productcategory);
$productcategory->save();
</script>