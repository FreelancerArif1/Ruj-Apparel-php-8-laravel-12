{{-- Create Category Modal --}}

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('productcategory.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                {{-- Modal Header --}}
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product Category</h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- Modal Body --}}
                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-12">
                            <div class="server_side_error"></div>
                        </div>

                        {{-- Title --}}
                        <div class="col-md-4">
                            <label for="category_title" class="form-label">Title</label>
                            <input type="text"
                                class="form-control"
                                id="category_title"
                                name="title"
                                placeholder="Enter Title">
                        </div>



                        {{-- Parent Category --}}
                        <div class="col-md-4">
                            <label for="category_parent_id" class="form-label">
                                Parent Category
                            </label>

                            <select name="parent_id"
                                id="category_parent_id"
                                class="form-control">

                                <option value="">Main Category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->full_path }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        {{-- Slug --}}
                        <div class="col-md-4">
                            <label for="category_slug" class="form-label">Slug</label>
                            <input type="text"
                                class="form-control"
                                id="category_slug"
                                name="slug"
                                placeholder="Auto generated slug"
                                readonly>
                        </div>
                        {{-- Short Description --}}
                        <div class="col-md-12">
                            <label class="form-label">Short Description</label>

                            <textarea name="short_description"
                                class="form-control"
                                rows="3"
                                placeholder="Enter Short Description"></textarea>
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6">
                            <label class="form-label">
                                Image <small class="text-muted">(H:585px, W:465px)</small>
                            </label>

                            <input type="file"
                                class="form-control"
                                name="image"
                                accept="image/jpeg,image/png,image/webp">
                        </div>

                        {{-- Serial --}}
                        <div class="col-md-6">
                            <label class="form-label">Serial</label>

                            <input type="number"
                                class="form-control"
                                name="serial"
                                placeholder="Enter Serial">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-control">
                                <option value="1" selected>Active</option>
                                <option value="2">Inactive</option>
                            </select>
                        </div>

                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-sm btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                        id="CreateModalSubmitBtn"
                        class="btn btn-sm btn-primary">
                        Submit
                    </button>
                </div>

            </form>


        </div>

    </div>

</div>


{{-- Edit Modal --}}

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>

<script>
    function generateCategorySlug() {

        let title = $('#category_title').val().trim();
        let id = $('input[name="id"]').val() || '';
        let parent_id = $('#category_parent_id').val() || '';

        if (!title) {
            $('#category_slug').val('');
            return;
        }

        $.ajax({
            url: "{{ route('admin.productcategory.generateSlug') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                title: title,
                id: id,
                parent_id: parent_id
            },
            success: function (response) {
                $('#category_slug').val(response.slug);
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    $(document).on('blur', '#category_title', generateCategorySlug);

    $(document).on('change', '#category_parent_id', generateCategorySlug);
</script>