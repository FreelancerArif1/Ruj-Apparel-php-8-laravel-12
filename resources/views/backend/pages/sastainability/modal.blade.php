<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('sastainability.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add New Sastainability</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        {{-- Main Information --}}

                        <div class="col-12">
                            <h5>Main Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Title</label>
                                <textarea class="form-control tinymceText"
                                    name="main_title"
                                    placeholder="Enter Main Title"
                                    rows="3"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Main Description</label>
                                <textarea class="form-control tinymceText"
                                    name="main_description"
                                    placeholder="Enter Main Description"
                                    rows="4"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Background Image</label>
                                <input type="file"
                                    class="form-control"
                                    name="background_image"
                                    accept="image/*">
                            </div>
                        </div>


                        {{-- Video Information --}}

                        <div class="col-12 mt-3">
                            <h5>Video Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Video Title</label>
                                <input type="text"
                                    class="form-control"
                                    name="video_title"
                                    placeholder="Enter Video Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Video</label>
                                <input type="file"
                                    class="form-control"
                                    name="video"
                                    accept="video/*">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Video Image</label>
                                <input type="file"
                                    class="form-control"
                                    name="video_image"
                                    accept="image/*">
                            </div>
                        </div>


                        {{-- Box 1 --}}

                        <div class="col-12 mt-3">
                            <h5>Box 1 Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 1 Title</label>
                                <input type="text" class="form-control"
                                    name="box_1_title"
                                    placeholder="Enter Box 1 Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 1 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_1_icon"
                                    placeholder="Enter Box 1 Icon">
                                <b>Search Icon</b>
                                <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Box 1 Description</label>
                                <textarea class="form-control"
                                    name="box_1_description"
                                    placeholder="Enter Box 1 Description"
                                    rows="3"></textarea>
                            </div>
                        </div>


                        {{-- Box 2 --}}

                        <div class="col-12 mt-3">
                            <h5>Box 2 Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 2 Title</label>
                                <input type="text" class="form-control"
                                    name="box_2_title"
                                    placeholder="Enter Box 2 Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 2 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_2_icon"
                                    placeholder="Enter Box 2 Icon">
                                <b>Search Icon</b>
                                <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Box 2 Description</label>
                                <textarea class="form-control"
                                    name="box_2_description"
                                    placeholder="Enter Box 2 Description"
                                    rows="3"></textarea>
                            </div>
                        </div>


                        {{-- Box 3 --}}

                        <div class="col-12 mt-3">
                            <h5>Box 3 Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 3 Title</label>
                                <input type="text" class="form-control"
                                    name="box_3_title"
                                    placeholder="Enter Box 3 Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 3 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_3_icon"
                                    placeholder="Enter Box 3 Icon">
                                <b>Search Icon</b>
                                <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Box 3 Description</label>
                                <textarea class="form-control"
                                    name="box_3_description"
                                    placeholder="Enter Box 3 Description"
                                    rows="3"></textarea>
                            </div>
                        </div>


                        {{-- Box 4 --}}

                        <div class="col-12 mt-3">
                            <h5>Box 4 Information</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 4 Title</label>
                                <input type="text" class="form-control"
                                    name="box_4_title"
                                    placeholder="Enter Box 4 Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box 4 Icon</label>
                                <input type="text" class="form-control"
                                    name="box_4_icon"
                                    placeholder="Enter Box 4 Icon">
                                <b>Search Icon</b>
                                <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Box 4 Description</label>
                                <textarea class="form-control"
                                    name="box_4_description"
                                    placeholder="Enter Box 4 Description"
                                    rows="3"></textarea>
                            </div>
                        </div>


                        {{-- Bottom Titles --}}

                        <div class="col-12 mt-3">
                            <h5>Bottom Titles</h5>
                            <hr style="border:0;border-top:2px solid red;opacity:1;">
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box Bellow Title 1</label>
                                <input type="text" class="form-control"
                                    name="box_bellow_title_1"
                                    placeholder="Enter Box Bellow Title 1">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Box Bellow Title 2</label>
                                <input type="text" class="form-control"
                                    name="box_bellow_title_2"
                                    placeholder="Enter Box Bellow Title 2">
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

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>