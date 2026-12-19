<!-- Create Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('product.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add New Product</h1>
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
                                        <option value="{{ $category->id }}">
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
                                    name="title" placeholder="Enter Title">
                            </div>
                        </div>

                        <!-- Slug -->
<!-- 
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Slug</label>
                                <input type="text" class="form-control"
                                    name="slug" placeholder="Enter Slug">
                            </div>
                        </div> -->

                        <!-- Description -->

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>

                                <textarea class="form-control tinymceText"
                                    name="description"
                                    placeholder="Enter Description"
                                    rows="4"></textarea>
                            </div>
                        </div>

                        <!-- Image -->

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" class="form-control"
                                    name="image" accept="image/*">
                            </div>
                        </div>

                        <!-- Serial -->

                        <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label>Serial</label>
                                <input type="text" class="form-control"
                                    name="serial" placeholder="Enter Serial">
                            </div>
                        </div>

                        <!-- Status -->

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>

                                <select name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="2">Inactive</option>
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
                                name="additional_info_1"></textarea>
                        </div>

                        <!-- Additional Info 2 -->
                        <div class="col-md-12">
                            <label>Additional Info 2</label>
                            <textarea class="form-control tinymceText"
                                name="additional_info_2"></textarea>
                        </div>
                        --}}

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" id="CreateModalSubmitBtn"
                        class="btn btn-sm btn-primary">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- Edit Modal -->

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>

</div>