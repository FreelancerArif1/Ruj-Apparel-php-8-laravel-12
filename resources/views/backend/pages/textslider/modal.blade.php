
<!-- Create Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('textslider.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Text Slider
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Title</label>

                                <input type="text"
                                    class="form-control"
                                    name="title"
                                    placeholder="Enter Title"
                                    required>

                            </div>
                        </div>

                        <!-- <div class="col-md-12">
                            <div class="form-group">

                                <label>Link</label>

                                <input type="text"
                                    class="form-control"
                                    name="link"
                                    placeholder="Enter Link">

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Image</label>

                                <input type="file"
                                    class="form-control"
                                    name="imagel"
                                    accept="image/jpeg,image/png,image/webp">

                            </div>
                        </div> -->

                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Serial</label>

                                <input type="text"
                                    class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial"
                                    required>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Status</label>

                                <select name="status"
                                    class="form-control"
                                    required>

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
