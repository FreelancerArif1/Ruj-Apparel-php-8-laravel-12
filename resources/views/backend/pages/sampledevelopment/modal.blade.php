
<!-- Create Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('sampledevelopment.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Sampledevelopment
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="title"
                                    placeholder="Enter Title">

                            </div>
                        </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Sample Category</label>
                            <select name="add_info_2" class="form-control">
                                <option value="">Select Sample Category</option>
                                @foreach ($samplecategories as $samplecategory)
                                    <option value="{{ $samplecategory->id }}">
                                        {{ $samplecategory->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                        <!-- Short Description -->
                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Short Description</label>

                                <textarea class="form-control"
                                    name="short_description"
                                    rows="3"
                                    placeholder="Enter Short Description"></textarea>

                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Description</label>

                                <textarea class="form-control tinymceText"
                                    name="description"
                                    rows="5"
                                    placeholder="Enter Description"></textarea>

                            </div>
                        </div>

                        <!-- Banner -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Banner</label>

                                <input type="file"
                                    class="form-control"
                                    name="banner"
                                    accept="image/*">

                            </div>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Image</label>

                                <input type="file"
                                    class="form-control"
                                    name="image"
                                    accept="image/*">

                            </div>
                        </div>

                        <!-- Serial -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Serial</label>

                                <input type="text"
                                    class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial">

                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Status</label>

                                <select name="status" class="form-control">

                                    <option value="1" selected>Active</option>

                                    <option value="2">Inactive</option>

                                </select>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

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


<!-- Edit Modal -->

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>
