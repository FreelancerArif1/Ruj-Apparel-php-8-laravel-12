
<!-- Create Modal -->
<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('sastainabilitypage.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">
                    <h1 class="modal-title fs-5">Add Sastainability Page</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="server_side_error"></div>

                        {{-- Main Section --}}
                        <div class="col-12">
                            <h5 class="mb-3">Main Section</h5>
                        </div>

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
                                <textarea class="form-control tinymceText"
                                    name="main_description"
                                    rows="4"
                                    placeholder="Enter Main Description"></textarea>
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


                        {{-- Counting Box Section --}}
                        <div class="col-12 mt-4">
                            <h5 class="mb-3">Counting Boxes</h5>
                        </div>

                        @for ($i = 1; $i <= 4; $i++)

                            <div class="col-12">
                                <hr>
                                <h6>Counting Box {{ $i }}</h6>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Title {{ $i }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="counting_box_{{ $i }}_title"
                                        placeholder="Enter Title">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Count {{ $i }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="counting_box_{{ $i }}_count"
                                        placeholder="Enter Count">
                                </div>
                            </div>

                        @endfor


                        {{-- Commitment Section --}}
                        <div class="col-12 mt-4">
                            <hr>
                            <h5 class="mb-3">Commitment Section</h5>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Commitment Title</label>
                                <textarea class="form-control tinymceText"
                                    name="commitment_title"
                                    rows="3"
                                    placeholder="Enter Commitment Title"></textarea>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Commitment Description</label>
                                <textarea class="form-control"
                                    name="commitment_description"
                                    rows="4"
                                    placeholder="Enter Commitment Description"></textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commitment Image</label>
                                <input type="file"
                                    class="form-control"
                                    name="commitment_image"
                                    accept="image/*">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commitment Image Title</label>
                                <input type="text"
                                    class="form-control"
                                    name="commitment_image_title"
                                    placeholder="Enter Image Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commitment Image Icon</label>
                                <input type="text"
                                    class="form-control"
                                    name="commitment_image_icon"
                                    placeholder="Enter Icon Class">

                                <small>
                                    <b>Search Icon</b>
                                    <a target="_blank" href="https://fontawesome.com/v4/icons/">Here</a>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commitment Image Description</label>
                                <input type="text"
                                    class="form-control"
                                    name="commitment_image_description"
                                    placeholder="Enter Image Description">
                            </div>
                        </div>


                        {{-- Certifications Section --}}
                        <div class="col-12 mt-4">
                            <hr>
                            <h5 class="mb-3">Certifications Section</h5>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Certifications Up Title</label>
                                <input type="text"
                                    class="form-control"
                                    name="certifications_up_title"
                                    placeholder="Enter Up Title">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Certifications Bottom Title</label>
                                <input type="text"
                                    class="form-control"
                                    name="certifications_bottom_title"
                                    placeholder="Enter Bottom Title">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Certifications Words</label>
                                <textarea class="form-control"
                                    name="certifications_word"
                                    rows="3"
                                    placeholder="Enter multiple words separated by commas or new lines"></textarea>

                                <small class="text-muted">
                                    Example: GOTS, OEKO-TEX, BSCI, WRAP
                                </small>
                            </div>
                        </div>


                        {{-- Partner Section --}}
                        <div class="col-12 mt-4">
                            <hr>
                            <h5 class="mb-3">Partner Section</h5>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Partner Up Title</label>
                                <input type="text"
                                    class="form-control"
                                    name="partner_up_title"
                                    placeholder="Enter Partner Up Title">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Partner Bottom Title</label>
                                <textarea class="form-control tinymceText"
                                    name="partner_bottom_title"
                                    rows="3"
                                    placeholder="Enter Partner Bottom Title"></textarea>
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


{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

        </div>
    </div>

</div>
