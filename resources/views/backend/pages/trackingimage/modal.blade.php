
<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('trackingimage.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Tracking Image
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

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

                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Description</label>

                                <textarea
                                    class="form-control tinymceText"
                                    name="description"
                                    placeholder="Enter Description"
                                    rows="4"></textarea>

                            </div>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Image</label>

                                <input type="file"
                                    class="form-control"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp">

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

                                    <option value="1" selected>
                                        Active
                                    </option>

                                    <option value="2">
                                        Inactive
                                    </option>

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
