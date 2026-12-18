<!-- Create Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('trackingtitle.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Tracking Title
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

                                <textarea
                                    class="form-control tinymceText"
                                    name="title"
                                    placeholder="Enter Title"
                                    rows="3"></textarea>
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
                                    rows="5"></textarea>
                            </div>

                        </div>

                        <!-- Image 1 -->

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Image 1</label>

                                <input type="file"
                                    class="form-control"
                                    name="image_1"
                                    accept="image/jpeg,image/png,image/webp">
                            </div>

                        </div>

                        <!-- Image 2 -->

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Image 2</label>

                                <input type="file"
                                    class="form-control"
                                    name="image_2"
                                    accept="image/jpeg,image/png,image/webp">
                            </div>

                        </div>

                        <!-- Image 3 -->

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Image 3</label>

                                <input type="file"
                                    class="form-control"
                                    name="image_3"
                                    accept="image/jpeg,image/png,image/webp">
                            </div>

                        </div>

                        <!-- Image 4 -->

                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Image 4</label>

                                <input type="file"
                                    class="form-control"
                                    name="image_4"
                                    accept="image/jpeg,image/png,image/webp">
                            </div>

                        </div>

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


{{-- Edit Modal --}}

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>