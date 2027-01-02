
<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('partnertext.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add New Partner Text</h1>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="server_side_error"></div>

                        <!-- Main Section -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Title</label>
                                <textarea class="form-control tinymceText"
                                    name="main_title"
                                    rows="3"
                                    placeholder="Enter Main Title"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Description</label>
                                <input type="text" class="form-control"
                                    name="main_description"
                                    placeholder="Enter Main Description">
                            </div>
                        </div>

                        <!-- Box 1 -->
                        <div class="col-12 mt-3">
                            <h5>Box 1</h5>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 1 Title</label>
                                <input type="text" class="form-control"
                                    name="box_1_title"
                                    placeholder="Enter Box 1 Title">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 1 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_1_icon"
                                    placeholder="Enter Box 1 Icon">
                                <small>
                                    <b>Search Icon</b>
                                    <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 1 Description</label>
                                <input type="text" class="form-control"
                                    name="box_1_description"
                                    placeholder="Enter Box 1 Description">
                            </div>
                        </div>

                        <!-- Box 2 -->
                        <div class="col-12 mt-3">
                            <h5>Box 2</h5>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 2 Title</label>
                                <input type="text" class="form-control"
                                    name="box_2_title"
                                    placeholder="Enter Box 2 Title">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 2 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_2_icon"
                                    placeholder="Enter Box 2 Icon">
                                <small>
                                    <b>Search Icon</b>
                                    <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 2 Description</label>
                                <input type="text" class="form-control"
                                    name="box_2_description"
                                    placeholder="Enter Box 2 Description">
                            </div>
                        </div>

                        <!-- Box 3 -->
                        <div class="col-12 mt-3">
                            <h5>Box 3</h5>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 3 Title</label>
                                <input type="text" class="form-control"
                                    name="box_3_title"
                                    placeholder="Enter Box 3 Title">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 3 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_3_icon"
                                    placeholder="Enter Box 3 Icon">
                                <small>
                                    <b>Search Icon</b>
                                    <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Box 3 Description</label>
                                <input type="text" class="form-control"
                                    name="box_3_description"
                                    placeholder="Enter Box 3 Description">
                            </div>
                        </div>

                        <!-- Bottom Left -->
                        <div class="col-12 mt-3">
                            <h5>Left Bottom</h5>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Left Bottom Title</label>
                                <input type="text" class="form-control"
                                    name="left_bottom_title"
                                    placeholder="Enter Left Bottom Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Left Bottom Description</label>
                                <input type="text" class="form-control"
                                    name="left_bottom_description"
                                    placeholder="Enter Left Bottom Description">
                            </div>
                        </div>

                        <!-- Bottom Right -->
                        <div class="col-12 mt-3">
                            <h5>Right Bottom</h5>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Right Bottom Title</label>
                                <input type="text" class="form-control"
                                    name="right_bottom_title"
                                    placeholder="Enter Right Bottom Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Right Bottom Description</label>
                                <input type="text" class="form-control"
                                    name="right_bottom_description"
                                    placeholder="Enter Right Bottom Description">
                            </div>
                        </div>

                        <!-- Certifications -->
                        <div class="col-md-12 mt-3">
                            <div class="form-group">
                                <label>Certifications Word</label>
                                <textarea class="form-control"
                                    name="certifications_word"
                                    rows="3"
                                    placeholder="Enter multiple words separated by comma, semicolon or new line"></textarea>
                                <small class="text-muted">
                                    Example: Certified, Sustainable, Responsible
                                </small>
                            </div>
                        </div>

                        <!-- Serial -->
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <label>Serial</label>
                                <input type="text" class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial">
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


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content"></div>
    </div>

</div>
